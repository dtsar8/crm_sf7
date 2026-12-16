<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the guides module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/guides')]
final class GuidesController
{

    #[Route('', name: 'guides_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'guides',
            'action' => 'list',
            'legacy' => 'guides',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'guides_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'guides',
            'action' => 'add',
            'legacy' => 'guides',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'guides_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'guides',
            'action' => 'edit',
            'legacy' => 'guides',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'guides_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'guides',
            'action' => 'delete',
            'legacy' => 'guides',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/report', name: 'guides_report', methods: ['GET'])]
    public function report(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'guides',
            'action' => 'report',
            'legacy' => 'guides/report',
            'status' => 'skeleton',
        ]);
    }
}
