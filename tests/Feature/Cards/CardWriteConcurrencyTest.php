<?php

namespace Tests\Feature\Cards;

use App\Models\CardPrintingPart;
use App\Models\Language;
use Closure;
use Database\Seeders\ContentLanguagesSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardWriteConcurrencyTest extends TestCase
{
    use BuildsCards;
    use UsesIsolatedSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();
    }

    private function race(Closure $first, string $operation, int $id, int $languageId = 0): string
    {
        $connection = DB::connection();
        $process = new Process([PHP_BINARY, base_path('tests/Fixtures/Cards/concurrent-write.php'), $this->isolatedSchema,
            $operation, (string) $id, (string) $languageId], base_path(), ['APP_ENV' => 'testing', 'DB_DATABASE' => 'gamestackr_testing']);
        $connection->beginTransaction();
        try {
            $first();
            $process->start();
            $deadline = microtime(true) + 8;
            $blocked = false;
            while ($process->isRunning() && microtime(true) < $deadline) {
                $pid = (int) $process->getOutput();
                if ($pid > 0 && $connection->scalar('SELECT pg_backend_pid() = ANY(pg_blocking_pids(?))', [$pid])) {
                    $blocked = true;
                    break;
                }
                usleep(10000);
            }
            $this->assertTrue($blocked, $process->getOutput().$process->getErrorOutput());
            $connection->commit();
            $process->wait();
            $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());

            return $process->getOutput();
        } finally {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack();
            }
            if ($process->isRunning()) {
                $process->stop();
            }
        }
    }

    public function test_different_language_patches_merge_but_stale_structured_edit_fails(): void
    {
        $part = $this->cardPart($this->cardDefinition());
        $patch = $this->race(fn () => $part->setTranslation('flavor_text', 'fr', 'Français')->save(), 'patch', $part->id);
        $this->assertStringContainsString('saved', $patch);
        $this->assertSame(['en' => 'English', 'fr' => 'Français'], $part->fresh()->getTranslations('flavor_text'));
        $this->assertSame(1, $part->fresh()->lock_version);
        $part->update(['characteristics' => ['hp' => 40]]);
        $this->assertSame(2, $part->lock_version);
        $conflict = $this->race(fn () => $part->update(['characteristics' => ['hp' => 50]]), 'structured', $part->id);
        $this->assertStringContainsString('rejected:lock_version', $conflict);
        $this->assertSame(3, $part->fresh()->lock_version);
        $this->assertSame(50, $part->fresh()->characteristics['hp']);
    }

    public function test_projection_without_read_version_may_edit_geometry_but_cannot_edit_snapshot(): void
    {
        $card = $this->cardDefinition();
        $placement = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))))->placements()->sole();
        $projected = CardPrintingPart::select('id')->findOrFail($placement->id);
        $this->assertTrue($projected->update(['orientation' => 90]));
        $this->assertSame(90, $placement->fresh()->orientation);
        $this->expectException(ValidationException::class);
        CardPrintingPart::select('id')->findOrFail($placement->id)->update(['printed_snapshot' => ['version' => 1, 'fields' => [], 'blocks' => ['status' => 'absent']]]);
    }

    public function test_form_versions_protect_ability_blocks_and_placement_snapshots(): void
    {
        $card = $this->cardDefinition();
        $placement = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))))->placements()->sole();
        $ability = $placement->part->abilities()->create(['key' => 'draw', 'kind' => 'ability', 'reference_text' => 'Draw one']);
        $first = $this->saveCatalog($ability, ['reference_text' => 'Draw two', 'lock_version' => 1]);
        $this->assertSame(2, $first->lock_version);
        try {
            $first->fresh()->update(['reference_text' => 'Draw three', 'lock_version' => 1]);
            $this->fail('A submitted version must also be checked by Eloquent.');
        } catch (ValidationException $error) {
            $this->assertArrayHasKey('lock_version', $error->errors());
        }
        $snapshot = ['version' => 1, 'fields' => [], 'blocks' => ['status' => 'absent']];
        $second = $this->saveCatalog($placement, ['printed_snapshot' => $snapshot, 'lock_version' => 1]);
        $this->assertSame(2, $second->lock_version);
        $snapshot['blocks']['status'] = 'unknown';
        try {
            $this->saveCatalog($second, ['printed_snapshot' => $snapshot, 'lock_version' => 1]);
            $this->fail('A submitted form version must be checked against the locked row.');
        } catch (ValidationException $error) {
            $this->assertArrayHasKey('lock_version', $error->errors());
        }
        $this->assertSame('absent', $placement->fresh()->printed_snapshot['blocks']['status']);
        $this->assertSame('Draw two', $ability->fresh()->reference_text);
    }

    public static function languageRaces(): array
    {
        return [['assign'], ['delete']];
    }

    #[DataProvider('languageRaces')]
    public function test_language_deletion_and_printed_assignment_serialize(string $second): void
    {
        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $language = $this->language('xy', 'Example');
        $first = $second === 'delete' ? fn () => $printing->languages()->create(['language_id' => $language->id]) : fn () => $language->delete();
        $this->assertStringContainsString('rejected:', $this->race($first, $second, $printing->id, $language->id));
        $this->assertSame($second === 'delete', Language::whereKey($language->id)->exists());
        $this->assertSame($second === 'delete', $printing->languages()->where('language_id', $language->id)->exists());
    }
}
