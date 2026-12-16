<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the inventory module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/inventory')]
final class InventoryController
{

    #[Route('', name: 'inventory_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'inventory',
            'action' => 'list',
            'legacy' => 'souvenirs',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'inventory_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'inventory',
            'action' => 'add',
            'legacy' => 'souvenirs',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'inventory_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'inventory',
            'action' => 'edit',
            'legacy' => 'souvenirs',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'inventory_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'inventory',
            'action' => 'delete',
            'legacy' => 'souvenirs',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/entries', name: 'inventory_entries', methods: ['GET'])]
    public function entries(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'inventory',
            'action' => 'list',
            'legacy' => 'souvenirs_entries/list',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/entries/add', name: 'inventory_entryAdd', methods: ['POST'])]
    public function entryAdd(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'inventory',
            'action' => 'add',
            'legacy' => 'souvenirs_entries/add',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/sales', name: 'inventory_sales', methods: ['GET'])]
    public function sales(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'inventory',
            'action' => 'list',
            'legacy' => 'souvenirs_sales/list',
            'status' => 'skeleton',
        ]);
    }
}
