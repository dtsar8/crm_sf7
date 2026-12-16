<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the payments module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/payments')]
final class PaymentsController
{

    #[Route('', name: 'payments_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'payments',
            'action' => 'cash',
            'legacy' => 'cash/cash, casha/cash',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'payments_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'payments',
            'action' => 'add',
            'legacy' => 'cash (target CRUD)',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'payments_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'payments',
            'action' => 'edit',
            'legacy' => 'cash/edit, casha/edit',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'payments_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'payments',
            'action' => 'delete',
            'legacy' => 'cash/delete, casha/delete',
            'status' => 'skeleton',
        ]);
    }
}
