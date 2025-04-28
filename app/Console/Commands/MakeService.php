<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeService extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service class';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = ucfirst($this->argument('name'));
        $servicePath = app_path("Services/{$name}Service.php");

        if (!File::exists($servicePath)) {
            File::ensureDirectoryExists(app_path('Services'));
            File::put($servicePath, $this->generateServiceContent($name));
            $this->info("Service [{$name}] created successfully at {$servicePath}");
        } else {
            $this->warn("Service [{$name}] already exists at {$servicePath}");
        }
    }

    protected function generateServiceContent($name)
    {
        return <<<PHP
<?php

namespace App\Services;

use App\Repositories\\{$name}Repository;

class {$name}Service extends BaseService 
{
    protected \$repository;

    public function __construct({$name}Repository \$repository)
    {
        \$this->repository = \$repository;
    }
}
PHP;
    }
}
