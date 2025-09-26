<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleRepository extends Command
{
    protected $signature = 'module:make-repository {name} {module}';

    protected $description = 'Générer un repository dans un module Laravel';

    public function handle()
    {
        $name = Str::studly($this->argument('name'));
        $module = Str::studly($this->argument('module'));

        $modulePath = base_path("Modules/{$module}");
        if (! File::exists($modulePath)) {
            $this->error("Le module '{$module}' n'existe pas !");

            return;
        }

        $repoPath = "{$modulePath}/Repositories/Eloquent";
        if (! File::exists($repoPath)) {
            File::makeDirectory($repoPath, 0755, true);
        }

        $filePath = "{$repoPath}/{$name}.php";
        if (File::exists($filePath)) {
            $this->error("Le repository '{$name}' existe déjà !");

            return;
        }

        $namespace = "Modules\\{$module}\\Repositories\\Eloquent";
        $stub = <<<EOT
<?php

namespace {$namespace};

class {$name} 
{
    //
}
EOT;

        File::put($filePath, $stub);

        $this->info("Le repository '{$name}' a été créé dans le module '{$module}'.");
    }
}
