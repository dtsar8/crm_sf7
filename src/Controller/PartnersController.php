<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the partners module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/partners')]
final class PartnersController
{

    #[Route('', name: 'partners_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'partners',
            'action' => 'partner',
            'legacy' => 'partner/partner',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/info', name: 'partners_info', methods: ['GET'])]
    public function info(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'partners',
            'action' => 'pp',
            'legacy' => 'partner/pp',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/purchase', name: 'partners_purchase', methods: ['GET'])]
    public function purchase(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'partners',
            'action' => 'pp_buy',
            'legacy' => 'partner/pp_buy',
            'status' => 'skeleton',
        ]);
    }
}
