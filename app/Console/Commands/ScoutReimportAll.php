<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ScoutReimportAll extends Command
{
    protected $signature = 'scout:reimport-all';
    protected $description = 'Flush and re-import all searchable models from app/Models';

    public function handle()
    {
        $modelPath = app_path('Models');
        $files = File::allFiles($modelPath);

        foreach ($files as $file) {
            $class = $this->getFullyQualifiedClassName($file->getRealPath());
            $modelExclude = ['Model', 'User'];
            $className = class_basename($class);
            if (!class_exists($class) || in_array($className, $modelExclude)) {
                continue;
            }

            $this->warn("Processing: {$class}");

            try {
                $class::removeAllFromSearch();
                $this->info("Flushed: $class");

                $class::makeAllSearchable();
                $this->info("Re-imported: $class");
            } catch (\Exception $e) {
                $this->error("Failed: {$class} – " . $e->getMessage());
            }
        }

        $this->info('Done reimporting all searchable models.');
    }

    private function getFullyQualifiedClassName($path)
    {
        $path = str_replace('\\', '/', $path);
        $appPath = str_replace('\\', '/', app_path());
        $relativePath = str_replace($appPath . '/', '', $path);
        $class = 'App\\' . str_replace('/', '\\', str_replace('.php', '', $relativePath));
        return $class;
    }
}
