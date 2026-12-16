<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Stage 2 skeleton for the trips module (see docs/MIGRATION_PLAN.md).
 * Routes mirror the legacy file-based convention; no business logic yet.
 */
#[Route('/trips')]
final class TripsController
{

    #[Route('', name: 'trips_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'list',
            'legacy' => 'trips',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/add', name: 'trips_add', methods: ['POST'])]
    public function add(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'add',
            'legacy' => 'trips',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/edit', name: 'trips_edit', methods: ['POST'])]
    public function edit(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'edit',
            'legacy' => 'trips',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/delete', name: 'trips_delete', methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'delete',
            'legacy' => 'trips',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/sell', name: 'trips_sell', methods: ['POST'])]
    public function sell(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'sell',
            'legacy' => 'trips/sell',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/ticket-view', name: 'trips_ticketView', methods: ['GET'])]
    public function ticketView(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'ticket_view',
            'legacy' => 'trips/ticket_view, trips/view-ticket',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/ticket-pdf', name: 'trips_ticketPdf', methods: ['GET'])]
    public function ticketPdf(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'ticket_pdf',
            'legacy' => 'trips/ticket_pdf',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/tickets-print', name: 'trips_ticketsPrint', methods: ['GET'])]
    public function ticketsPrint(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'tickets_print',
            'legacy' => 'trips/tickets_print',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/{id}/ticket-status', name: 'trips_updateTicketStatus', methods: ['POST'])]
    public function updateTicketStatus(int $id): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'update_ticket_status',
            'legacy' => 'trips/update_ticket_status',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/status-logs', name: 'trips_statusLogs', methods: ['GET'])]
    public function statusLogs(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'status_logs',
            'legacy' => 'trips/status_logs',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/autoadd', name: 'trips_autoadd', methods: ['POST'])]
    public function autoadd(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'autoadd',
            'legacy' => 'trips/autoadd',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/massadd', name: 'trips_massadd', methods: ['POST'])]
    public function massadd(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'massadd',
            'legacy' => 'trips/massadd',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/clear-notifications', name: 'trips_clearNotifications', methods: ['POST'])]
    public function clearNotifications(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'clear_notifications',
            'legacy' => 'trips/clear_notifications',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/guides-select', name: 'trips_guidesSelect', methods: ['GET'])]
    public function guidesSelect(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'get_guides_select',
            'legacy' => 'trips/get_guides_select',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/transport-select', name: 'trips_transportSelect', methods: ['GET'])]
    public function transportSelect(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'get_transport_select',
            'legacy' => 'trips/get_transport_select',
            'status' => 'skeleton',
        ]);
    }

    #[Route('/select-list', name: 'trips_tripsSelect', methods: ['GET'])]
    public function tripsSelect(): JsonResponse
    {
        return new JsonResponse([
            'module' => 'trips',
            'action' => 'get_trips_select',
            'legacy' => 'trips/get_trips_select',
            'status' => 'skeleton',
        ]);
    }
}
