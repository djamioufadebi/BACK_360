<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleInterface extends Command
{
    protected $signature = 'module:make-interface {name} {module}';

    public function handle()
    {
        $name = Str::studly($this->argument('name'));
        $module = Str::studly($this->argument('module'));

        $modulePath = base_path("Modules/{$module}");
        if (! File::exists($modulePath)) {
            $this->error("'{$module}' n'existe pas !");

            return;
        }

        $interfacePath = "{$modulePath}/Repositories/Contracts";
        if (! File::exists($interfacePath)) {
            File::makeDirectory($interfacePath, 0755, true);
        }

        $filePath = "{$interfacePath}/{$name}.php";
        if (File::exists($filePath)) {
            $this->error("'{$name}' existe déjà !");

            return;
        }

        $namespace = "Modules\\{$module}\\Repositories\Contracts";
        $stub = <<<EOT
<?php

namespace {$namespace};

interface {$name}
{
    //
}
EOT;

        File::put($filePath, $stub);

        $this->info("L'interface '{$name}' a été créée dans le module '{$module}'.");
    }
}
