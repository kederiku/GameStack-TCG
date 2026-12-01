<?php

namespace Database\Seeders;

use Database\Seeders\Cards\CardSeedWriter;
use Database\Seeders\Cards\RealCardManifest;
use Database\Seeders\Cards\RealCardMedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * @phpstan-import-type Counts from CardSeedWriter
 * @phpstan-import-type Manifest from RealCardManifest
 */
class CardRealSeeder extends Seeder
{
    private const GAMES = [
        'altered', 'cyberpunk', 'final-fantasy-tcg', 'flesh-and-blood', 'lorcana', 'magic',
        'naruto-mythos', 'one-piece', 'pokemon', 'riftbound', 'star-wars-unlimited', 'yu-gi-oh',
    ];

    /** @var array<string, array<string, Counts>> */
    private array $report = [];

    public function __construct(private readonly CardSeedWriter $writer, private readonly RealCardMedia $media) {}

    /** @return array{downloaded: int, reused: int} */
    public function prepare(): array
    {
        $manifest = $this->validatedManifest();

        return $this->media->prepare($manifest['media']);
    }

    public function run(): void
    {
        $this->report = [];
        $manifest = $this->validatedManifest();
        $this->media->verify($manifest['media']);

        $this->report = $this->writer->seed($manifest['batches'], 'real-', fn (?string $assetKey, string $languageCode): array => $assetKey === null ? [] : $this->media->image($assetKey, $languageCode));
    }

    /** @return array<string, array<string, Counts>> */
    public function report(): array
    {
        return $this->report;
    }

    /** @return array<string, int> */
    protected function expectedPerGame(): array
    {
        return array_fill_keys(self::GAMES, 50);
    }

    /** @return Manifest */
    protected function loadManifest(): array
    {
        return RealCardManifest::load();
    }

    /** @return Manifest */
    private function validatedManifest(): array
    {
        if (! app()->environment('local') && ! (app()->environment('testing') && DB::connection()->getDatabaseName() === 'gamestackr_testing')) {
            throw ValidationException::withMessages(['environment' => 'Le lot de cartes réelles est réservé à l’environnement local et à la base de test dédiée.']);
        }

        $manifest = $this->loadManifest();
        RealCardManifest::validate($manifest, $this->expectedPerGame());

        return $manifest;
    }
}
