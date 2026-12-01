<?php

namespace App\Console\Commands;

use Database\Seeders\CardDemoSeeder;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class SeedCardsDemo extends Command
{
    protected $signature = 'cards:seed-demo';

    protected $description = 'Ajouter les cartes de démonstration manquantes au catalogue local';

    public function handle(): int
    {
        try {
            app(CardDemoSeeder::class)->run();
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                foreach ($messages as $message) {
                    $this->error($message);
                }
            }

            return self::FAILURE;
        }

        $this->info('Cartes de démonstration disponibles.');

        return self::SUCCESS;
    }
}
