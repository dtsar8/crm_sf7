<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the statistics module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/statistics')]
final class StatisticsController
{

    #[Route('', name: 'statistics_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'stats',
            'legacy' => 'stats/stats',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/selling', name: 'statistics_selling', methods: ['GET'])]
    public function selling(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'selling',
            'legacy' => 'stats/selling',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/partners', name: 'statistics_partners', methods: ['GET'])]
    public function partners(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'partners',
            'legacy' => 'stats/partners',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/locations', name: 'statistics_locations', methods: ['GET'])]
    public function locations(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'points',
            'legacy' => 'stats/points',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/trips', name: 'statistics_trips', methods: ['GET'])]
    public function trips(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'tripslist',
            'legacy' => 'stats/tripslist',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/tickets', name: 'statistics_tickets', methods: ['GET'])]
    public function tickets(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'ticketslist',
            'legacy' => 'stats/ticketslist',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/notifications', name: 'statistics_notifications', methods: ['GET'])]
    public function notifications(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'sms',
            'legacy' => 'stats/sms',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/logs', name: 'statistics_logs', methods: ['GET'])]
    public function logs(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'statistics',
            'action' => 'log',
            'legacy' => 'stats/log',
            'status' => 'skeleton',
        ]);
    }
}
