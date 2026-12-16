<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the auth module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/auth')]
final class AuthController
{

    #[Route('/login', name: 'auth_login', methods: ['POST'])]
    public function login(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'auth',
            'action' => 'login',
            'legacy' => 'common/login',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/logout', name: 'auth_logout', methods: ['POST'])]
    public function logout(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'auth',
            'action' => 'logout',
            'legacy' => 'common/logout, users/logout',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/login-as', name: 'auth_loginAs', methods: ['POST'])]
    public function loginAs(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'auth',
            'action' => 'login_as',
            'legacy' => 'common/login_as',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/send-log-report', name: 'auth_sendLogReport', methods: ['POST'])]
    public function sendLogReport(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'auth',
            'action' => 'send_log_report',
            'legacy' => 'common/send_log_report',
            'status' => 'skeleton',
        ]);
    }
}
