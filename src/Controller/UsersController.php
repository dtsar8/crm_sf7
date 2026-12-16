<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the users module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/users')]
final class UsersController
{

    #[Route('', name: 'users_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'users',
            'action' => 'list',
            'legacy' => 'users',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'users_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'users',
            'action' => 'add',
            'legacy' => 'users',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'users_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'users',
            'action' => 'edit',
            'legacy' => 'users',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'users_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'users',
            'action' => 'delete',
            'legacy' => 'users',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/logout', name: 'users_logout', methods: ['POST'])]
    public function logout(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'users',
            'action' => 'logout',
            'legacy' => 'users/logout',
            'status' => 'skeleton',
        ]);
    }
}
