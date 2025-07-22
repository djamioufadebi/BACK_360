<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleRequest extends Command
{
    protected $signature = 'module:make-request {name} {module}';

    protected $description = 'Créer un Form Request dans un module spécifique';

    public function handle()
    {
        $name = $this->argument('name');
        $module = $this->argument('module');

        $modulePath = base_path("Modules/{$module}");
        if (! File::exists($modulePath)) {
            $this->error("Le module '{$module}' n'existe pas !");

            return;
        }

        $requestPath = "{$modulePath}/Http/Requests";
        if (! File::exists($requestPath)) {
            File::makeDirectory($requestPath, 0755, true);
        }

        $className = Str::studly($name);
        $fileName = "{$requestPath}/{$className}.php";

        if (File::exists($fileName)) {
            $this->error("Le Form Request '{$className}' existe déjà !");

            return;
        }

        $stub = $this->getStub();
        $stub = str_replace(['{{class}}', '{{namespace}}'], [$className, "Modules\\{$module}\\Http\\Requests"], $stub);

        File::put($fileName, $stub);

        $this->info("Le Form Request '{$className}' a été créé dans le module '{$module}'.");
    }

    protected function getStub()
    {
        return <<<EOT
<?php

namespace {{namespace}};

use Illuminate\Foundation\Http\FormRequest;

class {{class}} extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Ajoute tes règles ici
        ];
    }
}
EOT;
    }
}
