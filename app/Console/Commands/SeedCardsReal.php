<?php

namespace App\Console\Commands;

use Database\Seeders\CardRealSeeder;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class SeedCardsReal extends Command
{
    protected $signature = 'cards:seed-real';

    protected $description = 'Charger le lot de cartes réelles dans le catalogue local depuis le cache';

    public function handle(CardRealSeeder $seeder): int
    {
        try {
            $seeder->run();
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                foreach ($messages as $message) {
                    $this->error($message);
                }
            }

            return self::FAILURE;
        }

        $rows = [];
        foreach ($seeder->report() as $game => $languages) {
            foreach ($languages as $language => $counts) {
                $rows[] = [$game, $language, $counts['resolved'], $counts['created'], $counts['reused'], $counts['preserved']];
            }
        }
        $this->table(['Jeu', 'Langue', 'Résolues', 'Créées', 'Réutilisées', 'Retouches préservées'], $rows);

        return self::SUCCESS;
    }
}
