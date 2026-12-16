<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the external-api module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/api/external')]
final class ExternalApiController
{

    #[Route('/reserve', name: 'external-api_reserve', methods: ['POST'])]
    public function reserve(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'external-api',
            'action' => 'reserve',
            'legacy' => 'api_parus/reserve',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/confirm', name: 'external-api_confirm', methods: ['POST'])]
    public function confirm(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'external-api',
            'action' => 'confirm',
            'legacy' => 'api_parus/confirm',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/tours', name: 'external-api_tours', methods: ['GET'])]
    public function tours(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'external-api',
            'action' => 'tours',
            'legacy' => 'api_parus/tours',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/ticket-info', name: 'external-api_ticketInfo', methods: ['GET'])]
    public function ticketInfo(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'external-api',
            'action' => 'get_ticket_info',
            'legacy' => 'api_parus/get_ticket_info',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/ticket-url', name: 'external-api_ticketUrl', methods: ['GET'])]
    public function ticketUrl(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'external-api',
            'action' => 'get_ticket_url',
            'legacy' => 'api_parus/get_ticket_url',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/locations', name: 'external-api_locations', methods: ['GET'])]
    public function locations(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'external-api',
            'action' => 'get_locations',
            'legacy' => 'api_parus/get_sborpoints',
            'status' => 'skeleton',
        ]);
    }
}
