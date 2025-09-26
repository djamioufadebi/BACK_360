<?php

namespace Modules\InvoiceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceEmecefResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'emcef_qrCode' => $this->emcef_qrCode,
            'emcef_dateTime' => $this->emcef_dateTime,
            'emcef_codeMECeFDGI' => $this->emcef_codeMECeFDGI,
            'emcef_counters' => $this->emcef_counters,
            'emcef_nim' => $this->emcef_nim,
        ];
    }
}
