<?php

namespace App\Models;

use App\Actions\Cards\DeleteCardGraph;
use App\Support\Cards\CardProfileRules;
use App\Support\Cards\CardPublicationRules;
use App\Support\Cards\CardRecordRules;
use App\Support\Cards\CardWriteLocks;
use App\Support\Localization\ContentLanguageUsage;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;
use LogicException;

/**
 * @property int $game_id
 * @property-read Game $game
 */
abstract class CardRecord extends CatalogRecord
{
    public function delete(?int $expectedVersion = null): ?bool
    {
        if (! $this->exists) {
            return parent::delete();
        }
        if ($this instanceof CardPrinting || $this instanceof CardAssembly) {
            app(DeleteCardGraph::class)->handle($this);

            return $this->exists ? null : true;
        }

        try {
            $expectedVersion ??= $this->getRawOriginal('lock_version');

            return $this->getConnection()->transaction(function () use ($expectedVersion): ?bool {
                $persisted = $this->newQuery()->find((int) $this->getRawOriginal('id'));
                if ($persisted === null) {
                    return null;
                }
                ContentLanguageUsage::lock(ContentLanguageUsage::cardCodes($persisted), $this->getConnection());
                CardWriteLocks::acquire($persisted, []);
                $printing = CardRecordRules::lockedPrintingLanguageOwner($persisted);
                $query = $this->newQuery()->whereKey($persisted->id)->lockForUpdate();
                if ($persisted instanceof CardPrintingLanguage || $persisted instanceof CardPrintingPart) {
                    $query->where('printing_id', $printing?->id);
                }
                $row = $query->first();
                if ($row === null) {
                    return null;
                }
                CardRecordRules::assertVersion($row, $expectedVersion);
                if ($row instanceof CardPrintingLanguage && $printing !== null && CardProfileRules::usesPrintedLanguage($printing, $row->language_id)) {
                    throw ValidationException::withMessages(['language_id' => __('validation.cards.snapshot_language_in_use')]);
                }
                if ($row instanceof CardAssemblyMember && $row->assembly()->where('is_visible', true)->exists()) {
                    throw ValidationException::withMessages(['members' => __('validation.cards.hide_assembly_before_removing_member')]);
                }
                $this->setRawAttributes($row->getAttributes(), sync: true);
                $this->unsetRelations();
                $deleted = parent::delete();
                if ($deleted) {
                    CardPublicationRules::assertAffectedBy($row);
                }

                return $deleted;
            });
        } catch (ValidationException $error) {
            $this->exists = true;
            throw $error;
        }
    }

    /** @internal DeleteCardGraph calls this after removing the locked root's children. */
    final public function deleteGraphRoot(): ?bool
    {
        if (! $this instanceof CardPrinting && ! $this instanceof CardAssembly) {
            throw new LogicException('Graph deletion requires a printing or an assembly.');
        }

        return parent::delete();
    }

    protected function setSourcesAttribute(mixed $value): void
    {
        $this->attributes['sources'] = json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
    }

    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
