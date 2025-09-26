<?php

namespace Modules\ProductManagement\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Category;

class IndexCategoryInElasticsearch implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected Category $category) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // if (!elasticsearchIsActive()) {
        //     return;
        // }

        // try {
        //     $es->index($this->category);
        //     $this->category->update(['is_synced_to_es' => true]);
        // } catch (\Exception $e) {
        //     Log::error("Indexation Elasticsearch échouée pour catégorie ID {$this->category->id}: " . $e->getMessage());
        //     $this->category->update(['is_synced_to_es' => false]);
        //     throw $e;
        // }
    }
}
