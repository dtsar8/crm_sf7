<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the locations module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/locations')]
final class LocationsController
{

    #[Route('', name: 'locations_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'locations',
            'action' => 'list',
            'legacy' => 'points',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'locations_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'locations',
            'action' => 'add',
            'legacy' => 'points',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'locations_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'locations',
            'action' => 'edit',
            'legacy' => 'points',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'locations_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'locations',
            'action' => 'delete',
            'legacy' => 'points',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/map-upload', name: 'locations_mapUpload', methods: ['GET'])]
    public function mapUpload(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'locations',
            'action' => 'map_upload',
            'legacy' => 'sborpoints/map_upload',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/repair', name: 'locations_repair', methods: ['GET'])]
    public function repair(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'locations',
            'action' => 'repair',
            'legacy' => 'sborpoints/repair',
            'status' => 'skeleton',
        ]);
    }
}
