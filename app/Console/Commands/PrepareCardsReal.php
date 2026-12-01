<?php

namespace App\Console\Commands;

use Database\Seeders\CardRealSeeder;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class PrepareCardsReal extends Command
{
    protected $signature = 'cards:prepare-real';

    protected $description = 'Préparer le cache local des images du lot de cartes réelles';

    public function handle(CardRealSeeder $seeder): int
    {
        try {
            $counts = $seeder->prepare();
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                foreach ($messages as $message) {
                    $this->error($message);
                }
            }

            return self::FAILURE;
        }

        $this->info("Cache vérifié. Téléchargements ({$counts['downloaded']}), réutilisations ({$counts['reused']}).");

        return self::SUCCESS;
    }
}
