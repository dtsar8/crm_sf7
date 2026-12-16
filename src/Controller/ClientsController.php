<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the clients module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/clients')]
final class ClientsController
{

    #[Route('', name: 'clients_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'clients',
            'action' => 'list',
            'legacy' => 'companies',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'clients_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'clients',
            'action' => 'add',
            'legacy' => 'companies',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'clients_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'clients',
            'action' => 'edit',
            'legacy' => 'companies',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'clients_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'clients',
            'action' => 'delete',
            'legacy' => 'companies',
            'status' => 'skeleton',
        ]);
    }
}
