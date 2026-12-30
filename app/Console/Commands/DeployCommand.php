<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

use function Laravel\Prompts\select;

class DeployCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:deploy {tag? : The git tag to switch to, asked for when left out}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch the git tags, switch to one, install the dependencies, build the frontend, run the migrations and refresh the app caches and Octane';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (trim($this->git('status', '--porcelain')) !== '') {
            $this->components->error('There are uncommitted changes. Commit or stash them first.');

            return self::FAILURE;
        }

        $this->components->info('Fetching tags');
        $this->git('fetch', '--tags');

        $tags = array_values(array_filter(explode("\n", $this->git('tag', '--sort=-v:refname'))));

        if ($tags === []) {
            $this->components->error('No git tags found.');

            return self::FAILURE;
        }

        $tag = $this->argument('tag') ?? select(
            label: 'Which tag do you want to switch to?',
            options: $tags,
            default: $tags[0],
            hint: 'Currently on '.$this->currentRef(),
        );

        if (! in_array($tag, $tags, true)) {
            $this->components->error("Tag [{$tag}] does not exist.");

            return self::FAILURE;
        }

        $this->components->info("Switching to {$tag}");
        $this->git('checkout', $tag);

        // The dev packages stay installed, as the seeders use factories, which need Faker
        foreach ([['composer', 'install', '--no-interaction', '--prefer-dist', '--optimize-autoloader'], ['npm', 'ci'], ['npm', 'run', 'build']] as $command) {
            $this->components->info('Running '.implode(' ', $command));
            $this->shell(...$command);
        }

        foreach ([['optimize:clear'], ['migrate', '--force'], ['optimize'], ['octane:reload'], ['queue:restart']] as $arguments) {
            $this->components->info('Running '.implode(' ', $arguments));
            $this->shell(PHP_BINARY, 'artisan', ...[...$arguments, '--no-interaction']);
        }

        $this->components->info("Now on {$tag}");

        return self::SUCCESS;
    }

    private function currentRef(): string
    {
        $tag = trim(Process::path(base_path())->run(['git', 'describe', '--tags', '--exact-match', 'HEAD'])->output());

        return $tag !== '' ? $tag : trim($this->git('rev-parse', '--abbrev-ref', 'HEAD'));
    }

    private function git(string ...$arguments): string
    {
        return Process::path(base_path())->run(['git', ...$arguments])->throw()->output();
    }

    private function shell(string ...$command): void
    {
        Process::path(base_path())
            ->forever()
            ->run($command, fn (string $type, string $output) => $this->output->write($output))
            ->throw();
    }
}
