<?php

namespace Modules\ProductManagement\Console;

use App\Services\ElasticsearchService;
use Illuminate\Console\Command;
use Modules\ProductManagement\Entities\Category;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

class CreateESIndexes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'es:create-indexes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer les index Elasticsearch avec ngram';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $es = app(ElasticsearchService::class);

        $this->info('Création index categories...');

        $this->reindex(Category::class, 'categories', $es);

        $this->info('Index Elasticsearch créé avec ngram !');
    }

    protected function reindex($model, $index, $es)
    {
        $this->info("Traitement de $index...");

        $es->deleteIndex($index);

        $es->createIndex($index);

        $model::chunk(100, function ($items) use ($es, $index) {
            foreach ($items as $item) {
                $es->index($index, $item->id, $item->toArray());
            }
        });

        $this->info("$index réindexé.");
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
