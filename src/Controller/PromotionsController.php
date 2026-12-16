<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the promotions module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/promotions')]
final class PromotionsController
{

    #[Route('', name: 'promotions_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'promotions',
            'action' => 'list',
            'legacy' => 'promokods',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'promotions_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'promotions',
            'action' => 'add',
            'legacy' => 'promokods',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'promotions_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'promotions',
            'action' => 'edit',
            'legacy' => 'promokods',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'promotions_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'promotions',
            'action' => 'delete',
            'legacy' => 'promokods',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/campaigns', name: 'promotions_campaigns', methods: ['GET'])]
    public function campaigns(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'promotions',
            'action' => 'list',
            'legacy' => 'promos/list',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/outers', name: 'promotions_outers', methods: ['GET'])]
    public function outers(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'promotions',
            'action' => 'promouters',
            'legacy' => 'promouters/promouters',
            'status' => 'skeleton',
        ]);
    }
}
