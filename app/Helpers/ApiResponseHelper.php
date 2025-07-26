<?php

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

if (! function_exists('successResponse')) {
    function successResponse($message = 'Succès', $data = [], $status = Response::HTTP_OK): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}

if (! function_exists('createdResponse')) {
    function createdResponse($message = 'Créé avec succès', $data = []): JsonResponse
    {
        return successResponse($message, $data, Response::HTTP_CREATED);
    }
}

if (! function_exists(function: 'unauthorizedResponse')) {
    function unauthorizedResponse($message = 'Non autorisé'): JsonResponse
    {
        return response()->json([
            'message' => $message,
        ], Response::HTTP_UNAUTHORIZED);
    }
}

if (! function_exists('forbiddenResponse')) {
    function forbiddenResponse($message = 'Accès interdit'): JsonResponse
    {
        return response()->json([
            'message' => $message,
        ], Response::HTTP_FORBIDDEN);
    }
}

if (! function_exists('notFoundResponse')) {
    function notFoundResponse($message = 'Ressource introuvable'): JsonResponse
    {
        return response()->json([
            'message' => $message,
        ], Response::HTTP_NOT_FOUND);
    }
}

if (! function_exists('validationErrorResponse')) {
    function validationErrorResponse($errors = [], $message = 'Erreurs de validation'): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'errors' => $errors,
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}

if (! function_exists('serverErrorResponse')) {
    function serverErrorResponse($message = 'Erreur serveur'): JsonResponse
    {
        return response()->json([
            'message' => $message,
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
