<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeRepository extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:repository {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new repository class';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = ucfirst($this->argument('name'));
        $repoPath = app_path("Repositories/{$name}Repository.php");

        if (!File::exists($repoPath)) {
            File::ensureDirectoryExists(app_path('Repositories'));
            File::put($repoPath, $this->generateRepositoryContent($name));
            $this->info("Repository [{$name}] created successfully at {$repoPath}");
        } else {
            $this->warn("Repository [{$name}] already exists at {$repoPath}");
        }
    }

    protected function generateRepositoryContent($name)
    {
        return <<<PHP
<?php

namespace App\Repositories;

use App\Models\\{$name};

class {$name}Repository extends BaseRepository
{
    public function __construct({$name} \$model)
    {
        parent::__construct(\$model);
    }
}
PHP;
    }
}
