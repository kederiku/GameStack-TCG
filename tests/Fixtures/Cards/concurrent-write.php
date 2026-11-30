<?php

use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\Language;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

require __DIR__.'/../../../vendor/autoload.php';
$app = require __DIR__.'/../../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$connection = DB::connection();
[, $schema, $operation, $id, $languageId] = $argv;
if (! $app->environment('testing') || $connection->getDatabaseName() !== 'gamestackr_testing'
    || ! preg_match('/\Aisolated_test_[a-f0-9]{12}\z/', $schema)) {
    throw new LogicException('Card concurrency tests require their isolated testing schema.');
}
$connection->statement('SET search_path TO '.$schema);
$connection->statement("SET statement_timeout TO '10s'");
fwrite(STDOUT, $connection->scalar('SELECT pg_backend_pid()')."\n");
fflush(STDOUT);
try {
    match ($operation) {
        'patch' => CardPart::findOrFail($id)->setTranslation('flavor_text', 'en', 'English')->save(),
        'structured' => CardPart::findOrFail($id)->update(['characteristics' => ['hp' => 90]]),
        'assign' => CardPrinting::findOrFail($id)->languages()->create(['language_id' => $languageId]),
        'delete' => Language::findOrFail($languageId)->delete(),
    };
    fwrite(STDOUT, "saved\n");
} catch (ValidationException $error) {
    fwrite(STDOUT, 'rejected:'.implode(',', array_keys($error->errors()))."\n");
}
