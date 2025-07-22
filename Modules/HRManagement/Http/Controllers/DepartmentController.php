<?php

namespace Modules\HRManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\HRManagement\Http\Requests\DepartmentRequest;
use Modules\HRManagement\Services\DepartmentService;
use Symfony\Component\HttpFoundation\Response;

class DepartmentController extends Controller
{
    protected DepartmentService $department_service;

    public function __construct(DepartmentService $department_service)
    {
        $this->department_service = $department_service;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index()
    {
        return view('hrmanagement::index');
    }

    /**
     * store
     *
     * @param  mixed  $department_request
     * @return void
     */
    public function store(DepartmentRequest $department_request)
    {
        try {
            $client = $this->department_service->storeDepartment($department_request->validated());
            Log::info('Département créé avec succès');

            return response()->json(['data' => $client, 'message' => 'Département créé avec succès'], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            Log::error('Les données fournies ne sont pas valides : '.json_encode($e->getMessage()));

            return response()->json([
                'message' => $e->getMessage(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Throwable $e) {
            Log::error('Controlleur : '.$e->getMessage());

            return response()->json([
                'message' => 'Une erreur est survenue lors de la création du client. Veuillez réessayer.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('hrmanagement::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('hrmanagement::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
