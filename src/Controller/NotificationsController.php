<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the notifications module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/notifications')]
final class NotificationsController
{

    #[Route('', name: 'notifications_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'notifications',
            'action' => 'set',
            'legacy' => 'sms/set',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/send', name: 'notifications_send', methods: ['POST'])]
    public function send(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'notifications',
            'action' => 'send',
            'legacy' => 'sms/send',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/log', name: 'notifications_log', methods: ['GET'])]
    public function log(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'notifications',
            'action' => 'log',
            'legacy' => 'sms/log',
            'status' => 'skeleton',
        ]);
    }
}
