<?php

namespace Modules\ProductManagement\Observers;

use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Services\OtherCaracteristicService;

class ProductObserver
{
    public function __construct(protected OtherCaracteristicService $other_caracteristic_service) {}

    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        // $request = app(Request::class);
        // if ($request->has('caracteristics') && is_array($request->input('caracteristics'))) {
        //     $caracteristics = $request->input('caracteristics');
        //     foreach ($caracteristics as $caracteristic) {
        //         $this->other_caracteristic_service->createOtherCaracteristic([
        //             'product_id' => $product->id,
        //             'label' => $caracteristic->label,
        //             'type_label' => $caracteristic->type_label,
        //             'value' => $caracteristic->value,
        //         ]);
        //     }
        // }
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
        //
    }
}
