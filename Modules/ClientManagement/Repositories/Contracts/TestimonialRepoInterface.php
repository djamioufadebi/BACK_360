<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\Testimonial;

interface TestimonialRepoInterface
{
    public function getAll(Request $request);

    public function getClientTestimonials(Request $request): AnonymousResourceCollection;

    public function create($data): Testimonial;

    public function findByUUid($uuid): Testimonial;

    public function findById($id): Testimonial;

    public function update(Testimonial $testimonial, $data): Testimonial;

    public function delete(Testimonial $testimonial): bool;
}