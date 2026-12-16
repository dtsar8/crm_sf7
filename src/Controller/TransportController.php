<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the transport module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/transport')]
final class TransportController
{

    #[Route('', name: 'transport_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'transport',
            'action' => 'list',
            'legacy' => 'transport',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'transport_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'transport',
            'action' => 'add',
            'legacy' => 'transport',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'transport_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'transport',
            'action' => 'edit',
            'legacy' => 'transport',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'transport_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'transport',
            'action' => 'delete',
            'legacy' => 'transport',
            'status' => 'skeleton',
        ]);
    }
}
