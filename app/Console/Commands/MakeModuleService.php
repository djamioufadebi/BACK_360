<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleService extends Command
{
    protected $signature = 'module:make-service {name} {module}';

    protected $description = 'Générer un service dans un module Laravel';

    public function handle()
    {
        $name = Str::studly($this->argument('name'));
        $module = Str::studly($this->argument('module'));

        $modulePath = base_path("Modules/{$module}");
        if (! File::exists($modulePath)) {
            $this->error("Le module '{$module}' n'existe pas !");

            return;
        }

        $servicePath = "{$modulePath}/Services";
        if (! File::exists($servicePath)) {
            File::makeDirectory($servicePath, 0755, true);
        }

        $filePath = "{$servicePath}/{$name}.php";
        if (File::exists($filePath)) {
            $this->error("Le service '{$name}' existe déjà !");

            return;
        }

        $namespace = "Modules\\{$module}\\Services";
        $stub = <<<EOT
<?php

namespace {$namespace};

class {$name} 
{
    //
}
EOT;

        File::put($filePath, $stub);

        $this->info("Le service '{$name}' a été créé dans le module '{$module}'.");
    }
}
