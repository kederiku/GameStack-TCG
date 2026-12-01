<?php

namespace Database\Seeders;

use Database\Seeders\Cards\CardSeedWriter;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** @phpstan-import-type Batch from CardSeedWriter */
class CardDemoSeeder extends Seeder
{
    public function __construct(private readonly CardSeedWriter $writer) {}

    public function run(): void
    {
        if (! app()->environment('local') && ! (app()->environment('testing') && DB::connection()->getDatabaseName() === 'gamestackr_testing')) {
            throw ValidationException::withMessages(['environment' => 'Le catalogue de démonstration est réservé à l’environnement local et à la base de test dédiée.']);
        }

        /** @var list<Batch> $manifest */
        $manifest = require __DIR__.'/data/cards-demo.php';

        $this->writer->seed($manifest, 'demo-', static fn (?string $assetKey, string $languageCode): array => [
            'image' => new UploadedFile(resource_path('images/cards-demo/placeholder.svg'), 'placeholder.svg', test: true),
            'kind' => 'demonstration', 'role' => 'demo-overview',
            'alt_text' => ['fr' => 'Visuel de démonstration', 'en' => 'Demonstration image'],
        ]);
    }
}
