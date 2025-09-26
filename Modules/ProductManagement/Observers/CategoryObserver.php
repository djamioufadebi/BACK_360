<?php

namespace Modules\ProductManagement\Observers;

use App\Services\ElasticsearchService;
use Modules\ProductManagement\Entities\Category;

class CategoryObserver
{
    /**
     * Handle the Category "created" event.
     */
    public function created(Category $category): void
    {
        if (! elasticsearchIsActive()) {
            return;
        }
        app(ElasticsearchService::class)->index('categories', $category->id, $category->toArray());
    }

    /**
     * Handle the Category "updated" event.
     */
    public function updated(Category $category): void
    {
        if (! elasticsearchIsActive()) {
            return;
        }
        app(ElasticsearchService::class)->index('categories', $category->id, $category->toArray());
    }

    /**
     * Handle the Category "deleted" event.
     */
    public function deleted(Category $category): void
    {
        if (! elasticsearchIsActive()) {
            return;
        }
        app(ElasticsearchService::class)->delete('categories', $category->id);
    }

    /**
     * Handle the Category "restored" event.
     */
    public function restored(Category $category): void
    {
        //
    }

    /**
     * Handle the Category "force deleted" event.
     */
    public function forceDeleted(Category $category): void
    {
        //
    }
}
