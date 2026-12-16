<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the api module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/api/v1')]
final class ApiController
{

    #[Route('/reserve', name: 'api_reserve', methods: ['POST'])]
    public function reserve(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'api',
            'action' => 'reserve',
            'legacy' => 'api/reserve',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/ticket', name: 'api_ticket', methods: ['GET'])]
    public function ticket(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'api',
            'action' => 'ticket',
            'legacy' => 'api/ticket',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/ticket2', name: 'api_ticket2', methods: ['GET'])]
    public function ticket2(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'api',
            'action' => 'ticket2',
            'legacy' => 'api/ticket2',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/tours', name: 'api_tours', methods: ['GET'])]
    public function tours(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'api',
            'action' => 'tours',
            'legacy' => 'api/tours',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/info', name: 'api_info', methods: ['GET'])]
    public function info(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'api',
            'action' => 'info',
            'legacy' => 'api/info',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/collection', name: 'api_collection', methods: ['GET'])]
    public function collection(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'api',
            'action' => 'collection',
            'legacy' => 'api/collection',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/log-in-out', name: 'api_logInOut', methods: ['POST'])]
    public function logInOut(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'api',
            'action' => 'log_in_out',
            'legacy' => 'api/log_in_out',
            'status' => 'skeleton',
        ]);
    }
}
