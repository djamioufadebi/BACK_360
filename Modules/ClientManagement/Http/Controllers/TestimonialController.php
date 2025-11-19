<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Testimonial;
use Modules\ClientManagement\Http\Requests\TestimonialRequest;
use Modules\ClientManagement\Services\TestimonialService;
use Modules\ClientManagement\Transformers\TestimonialResource;

/**
 * @group Gestion des témoignages
 *
 * Ces points de terminaisons permettent de gérer les témoignages.
 */
class TestimonialController extends Controller
{
     public function __construct(protected TestimonialService $testimonial_service) {}

    /**
     * Obtenir toutes les témoignages
     *
     * Ce point de terminaison permet d'accéder à la liste des témoignages.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $testimonials = $this->testimonial_service->getAllTestimonials($request);

        return successResponse('Liste des témoignages', TestimonialResource::collection($testimonials));
    }

    /**
     * Créer un témoignages
     *
     * Ce point de terminaison permet à l'employée de créer un témoignages.
     *
     */
    public function store(TestimonialRequest $request)
    {
        $testimonial = $this->testimonial_service->createTestimonial($request->validated());
        return createdResponse('Témoignage enregistré avec succès', new TestimonialResource($testimonial));
    }

    /**
     * Obtenir le détail d'un témoignage
     *
     * Ce point de terminaison permet d'avoir le détail d'un témoignage.
     *
     * @authenticated
     *
     */
    public function show(Testimonial $testimonial)
    {
        $testimonial->loadMissing('creator');
        return successResponse('Détail témoignage', new TestimonialResource($testimonial));
    }


    /**
     * Obtenir la mise à jour d'un témoignage
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'un témoignage.
     *     
     */
    public function update(TestimonialRequest $request, Testimonial $testimonial)
    {
        $testimonial = $this->testimonial_service->updateTestimonial($testimonial, $request->validated());
        return successResponse('Témoignage mis à jour avec succès', new TestimonialResource($testimonial));
    }

    /**
     * Obtenir la suppression d'un témoignage
     *
     * Ce point de terminaison permet de supprimer un témoignage.
     *
     * @authenticated
     */
    public function destroy(Testimonial $testimonial)
    {
        $this->testimonial_service->deleteTestimonial($testimonial);
        return successResponse('Témoignage supprimé avec succès');
    }

   
    /**
     * Changer le statut d'un témoignage
     *
     * Ce point de terminaison permet de changer le statut d'un témoignage (Activé ou Désactivé).
     *
     * @authenticated
     *
     */
    public function setStatus(Testimonial $testimonial)
    {
        $testimonial = $this->testimonial_service->setTestimonialStatus($testimonial);
        return successResponse('Statut changé avec succès', new TestimonialResource($testimonial));
    }

}
