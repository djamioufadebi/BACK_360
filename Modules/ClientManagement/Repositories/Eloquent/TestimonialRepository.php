<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Modules\ClientManagement\Entities\Testimonial;
use Modules\ClientManagement\Repositories\Contracts\TestimonialRepoInterface;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Transformers\TestimonialResource;

class TestimonialRepository implements TestimonialRepoInterface
{
    use DynamicQueryTrait;

    public function getAll(Request $request)
    {
        return Testimonial::with(['client', 'creator', 'editor'])->latest()->get();
    }

    public function getClientTestimonials(Request $request): AnonymousResourceCollection
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            throw new UnauthorizedException('Merci de vous authentifier');
        }

        $target = $user->target;
        if (!$target || !$target instanceof Client) {
            throw new ModelNotFoundException('Aucune information trouvée');
        }

        $client = $target;
        
        $relation = $client->testimonials();
        $query = $relation->getQuery();
        $query->orderBy('created_at', 'desc');
        
        $searchable = [
            'content',
            'rating',
            'created_at'
        ];
        
        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $testimonials = $this->applyDynamicPagination($query, $request, $searchable);

        return TestimonialResource::collection($testimonials);
    }

    public function create($data): Testimonial
    {
        return Testimonial::create($data);
    }

    public function findById($id): Testimonial
    {
        $testimonial = Testimonial::with(['creator', 'editor'])->find($id);
        if (!$testimonial) {
            throw new ModelNotFoundException('Témoignage non trouvé');
        }
        return $testimonial;
    }

    public function findByUuid($uuid): Testimonial
    {
        $testimonial = Testimonial::with(['creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$testimonial) {
            throw new ModelNotFoundException('Témoignage non trouvé');
        }
        return $testimonial;
    }

    public function update(Testimonial $testimonial, $data): Testimonial
    {
        $testimonial->update($data);
        return $testimonial;
    }

    public function delete(Testimonial $testimonial): bool
    {
        return $testimonial->delete();
    }

}