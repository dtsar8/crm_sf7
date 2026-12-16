<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the tech module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/tech')]
final class TechController
{

    #[Route('/update-tickets', name: 'tech_updateTickets', methods: ['POST'])]
    public function updateTickets(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'tech',
            'action' => 'update_tickets',
            'legacy' => '_tech/update_tickets',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/update-trips', name: 'tech_updateTrips', methods: ['POST'])]
    public function updateTrips(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'tech',
            'action' => 'update_trips',
            'legacy' => '_tech/update_trips',
            'status' => 'skeleton',
        ]);
    }
}
