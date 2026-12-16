<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the catalog module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/catalog')]
final class CatalogController
{

    #[Route('', name: 'catalog_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'catalog',
            'action' => 'list',
            'legacy' => 'tours',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'catalog_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'catalog',
            'action' => 'add',
            'legacy' => 'tours',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'catalog_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'catalog',
            'action' => 'edit',
            'legacy' => 'tours',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'catalog_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'catalog',
            'action' => 'delete',
            'legacy' => 'tours',
            'status' => 'skeleton',
        ]);
    }
}
