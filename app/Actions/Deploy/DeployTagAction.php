<?php

namespace App\Actions\Deploy;

use Illuminate\Process\Exceptions\ProcessFailedException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;

class DeployTagAction
{
    /**
     * Deploys a git tag of this app with app:deploy. It runs as its own process, so that the artisan commands it starts
     * load the code of the new tag.
     *
     * @throws ProcessFailedException
     */
    public function execute(string $tag): void
    {
        $result = Process::path(base_path())
            ->forever()
            ->run([PHP_BINARY, 'artisan', 'app:deploy', $tag, '--no-interaction']);

        Log::info('DeployTagAction', ['tag' => $tag, 'output' => $result->output()]);

        $result->throw();
    }
}
