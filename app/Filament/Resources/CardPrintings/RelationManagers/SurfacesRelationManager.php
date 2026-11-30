<?php

namespace App\Filament\Resources\CardPrintings\RelationManagers;

use App\Actions\Cards\CopyPrintedSnapshot;
use App\Filament\Resources\Cards\Schemas\CardForm;
use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Cards\CardSnapshotFields;
use App\Filament\Support\Cards\PrintingChildrenManager;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingState;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;

class SurfacesRelationManager extends PrintingChildrenManager
{
    protected static string $relationship = 'sides';

    /** @var array<int,int> */
    #[Locked]
    public array $copyVersions = [];

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('printing.surfaces');
    }

    public function form(Schema $schema): Schema
    {
        $printing = $this->printing();
        $profile = CardForm::profile($printing->game_id);

        return $schema->components([
            CatalogFields::enum('side', __('printing.side'), CardPrintingFields::labels(['front', 'back']))->default('front')->disabledOn('edit')->dehydrated(),
            CardPrintingFields::text('role')->default('standard')->required(),
            CatalogFields::name()->required(false),
            CardPrintingFields::text('illustration_credit'), CatalogFields::order(),
            ...TranslationFields::schema(CardPrintingSide::class),
            CardPrintingFields::rows('states')->maxItems(20)->default([['key' => 'standard', 'is_default' => true]])->schema([
                Hidden::make('id'),
                CardPrintingFields::text('key')->required()->disabled(fn (Get $get): bool => filled($get('id')))->dehydrated(),
                CatalogFields::name()->required(false),
                Toggle::make('is_default')->label(__('printing.is_default'))->default(false), CatalogFields::order(),
                ...TranslationFields::schema(CardPrintingState::class, fn (Get $get): ?CardPrintingState => CardPrintingState::query()->where('printing_id', $printing->id)->find(CatalogFields::positiveId($get('../id')))),
                CardPrintingFields::rows('placements')->maxItems(40)->schema([
                    Hidden::make('id'),
                    CardPrintingFields::text('key')->required()->default('main')->disabled(fn (Get $get): bool => filled($get('id')))->dehydrated(),
                    Select::make('card_part_id')->label(__('printing.part'))->required()->searchable()->options(fn (): array => CardPrintingFields::parts($printing->game_id))
                        ->disabled(fn (Get $get): bool => filled($get('id')))->dehydrated(),
                    CardPrintingFields::text('fragment_key'),
                    CatalogFields::enum('role', __('printing.role'), CardPrintingFields::labels(CardPrintingPart::ROLES))->default('rules'),
                    CardPrintingFields::orientation(), CatalogFields::order(),
                    ...CardSnapshotFields::schema($profile, 'printed_snapshot'),
                ]),
            ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->emptyStateHeading(__('admin.labels.no-records'))->description(__('printing.surface_help'))->recordTitleAttribute('side')->columns([
            TextColumn::make('side')->label(__('printing.side'))->formatStateUsing(fn (string $state): string => __('printing.options.'.$state)),
            TextColumn::make('name')->label(__('admin.labels.name')),
            TextColumn::make('states_count')->counts('states')->label(__('printing.states')),
        ])->headerActions([$this->createNested()])->recordActions([
            $this->editNested(),
            Action::make('copy-reference-text')->label(__('printing.copy'))->modalDescription(__('printing.copy_help'))->schema([
                Select::make('placement_id')->label(__('printing.placement'))->required()->options(fn (CardPrintingSide $record): array => CardPrintingFields::placements($this->printing()->id, $record->id)),
            ])->mountUsing(function (Schema $schema, CardPrintingSide $record): void {
                $this->copyVersions = $this->printing()->placements()->where('side_id', $record->id)->pluck('lock_version', 'id')->all();
                $schema->fill();
            })->action(function (Action $action, CardPrintingSide $record, array $data): void {
                Gate::authorize('update', $this->printing());
                CatalogActions::withFieldErrors($this->actionStatePath($action), function () use ($record, $data): void {
                    $id = (int) $data['placement_id'];
                    $placement = $this->printing()->placements()->where('side_id', $record->id)->find($id);
                    if ($placement === null || ! isset($this->copyVersions[$id])) {
                        throw ValidationException::withMessages(['placement_id' => __('catalog.cards.graph_changed')]);
                    }
                    app(CopyPrintedSnapshot::class)->handle($placement, $this->copyVersions[$id]);
                }, ['lock_version' => 'placement_id']);
                Notification::make()->success()->title(__('printing.copied'))->send();
            }),
            CatalogActions::delete(),
        ]);
    }
}
