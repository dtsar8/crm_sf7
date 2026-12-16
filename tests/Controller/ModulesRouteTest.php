<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Stage 2 route smoke tests: every module skeleton route must respond
 * with the uniform stub JSON shape {module, action, legacy, status}.
 */
final class ModulesRouteTest extends WebTestCase
{
    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function moduleListProvider(): iterable
    {
        yield 'users' => ['/users', 'users', 'list'];
        yield 'clients' => ['/clients', 'clients', 'list'];
        yield 'partners' => ['/partners', 'partners', 'partner'];
        yield 'catalog' => ['/catalog', 'catalog', 'list'];
        yield 'trips' => ['/trips', 'trips', 'list'];
        yield 'locations' => ['/locations', 'locations', 'list'];
        yield 'payments' => ['/payments', 'payments', 'cash'];
        yield 'promotions' => ['/promotions', 'promotions', 'list'];
        yield 'inventory' => ['/inventory', 'inventory', 'list'];
        yield 'notifications' => ['/notifications', 'notifications', 'set'];
        yield 'statistics' => ['/statistics', 'statistics', 'stats'];
        yield 'guides' => ['/guides', 'guides', 'list'];
        yield 'transport' => ['/transport', 'transport', 'list'];
    }

    #[DataProvider('moduleListProvider')]
    public function testModuleListRoute(string $path, string $module, string $action): void
    {
        $client = static::createClient();
        $this->assertSkeleton($client, 'GET', $path, $module, $action);
    }

    /**
     * @return iterable<string, array{string, string, string, string}>
     */
    public static function crudProvider(): iterable
    {
        yield 'users add' => ['POST', '/users/add', 'users', 'add'];
        yield 'users edit' => ['POST', '/users/1/edit', 'users', 'edit'];
        yield 'users delete' => ['POST', '/users/1/delete', 'users', 'delete'];
        yield 'catalog add' => ['POST', '/catalog/add', 'catalog', 'add'];
        yield 'trips add' => ['POST', '/trips/add', 'trips', 'add'];
        yield 'trips edit' => ['POST', '/trips/2/edit', 'trips', 'edit'];
        yield 'locations delete' => ['POST', '/locations/3/delete', 'locations', 'delete'];
        yield 'guides report' => ['GET', '/guides/report', 'guides', 'report'];
    }

    #[DataProvider('crudProvider')]
    public function testCrudRoutes(string $method, string $path, string $module, string $action): void
    {
        $client = static::createClient();
        $this->assertSkeleton($client, $method, $path, $module, $action);
    }

    public function testAuthRoutes(): void
    {
        $client = static::createClient();
        $this->assertSkeleton($client, 'POST', '/auth/login', 'auth', 'login');
        $this->assertSkeleton($client, 'POST', '/auth/logout', 'auth', 'logout');
        $this->assertSkeleton($client, 'POST', '/auth/login-as', 'auth', 'login_as');
    }

    public function testTripsBusinessRoutes(): void
    {
        $client = static::createClient();
        $this->assertSkeleton($client, 'POST', '/trips/sell', 'trips', 'sell');
        $this->assertSkeleton($client, 'GET', '/trips/5/ticket-pdf', 'trips', 'ticket_pdf');
        $this->assertSkeleton($client, 'GET', '/trips/5/ticket-view', 'trips', 'ticket_view');
        $this->assertSkeleton($client, 'POST', '/trips/5/ticket-status', 'trips', 'update_ticket_status');
        $this->assertSkeleton($client, 'GET', '/trips/guides-select', 'trips', 'get_guides_select');
    }

    public function testApiRoutes(): void
    {
        $client = static::createClient();
        $this->assertSkeleton($client, 'GET', '/api/v1/tours', 'api', 'tours');
        $this->assertSkeleton($client, 'POST', '/api/v1/reserve', 'api', 'reserve');
        $this->assertSkeleton($client, 'GET', '/api/v1/ticket', 'api', 'ticket');
        $this->assertSkeleton($client, 'GET', '/api/external/tours', 'external-api', 'tours');
        $this->assertSkeleton($client, 'POST', '/api/external/confirm', 'external-api', 'confirm');
        $this->assertSkeleton($client, 'GET', '/api/external/locations', 'external-api', 'get_locations');
    }

    public function testTechRoutes(): void
    {
        $client = static::createClient();
        $this->assertSkeleton($client, 'POST', '/tech/update-trips', 'tech', 'update_trips');
        $this->assertSkeleton($client, 'POST', '/tech/update-tickets', 'tech', 'update_tickets');
    }

    /**
     * @return iterable<string, array{string, string, string, string}>
     */
    public static function allRoutesProvider(): iterable
    {
        yield 'POST /auth/login' => ['POST', '/auth/login', 'auth', 'login'];
        yield 'POST /auth/logout' => ['POST', '/auth/logout', 'auth', 'logout'];
        yield 'POST /auth/login-as' => ['POST', '/auth/login-as', 'auth', 'login_as'];
        yield 'POST /auth/send-log-report' => ['POST', '/auth/send-log-report', 'auth', 'send_log_report'];
        yield 'GET /users' => ['GET', '/users', 'users', 'list'];
        yield 'POST /users/add' => ['POST', '/users/add', 'users', 'add'];
        yield 'POST /users/1/edit' => ['POST', '/users/1/edit', 'users', 'edit'];
        yield 'POST /users/1/delete' => ['POST', '/users/1/delete', 'users', 'delete'];
        yield 'POST /users/logout' => ['POST', '/users/logout', 'users', 'logout'];
        yield 'GET /clients' => ['GET', '/clients', 'clients', 'list'];
        yield 'POST /clients/add' => ['POST', '/clients/add', 'clients', 'add'];
        yield 'POST /clients/1/edit' => ['POST', '/clients/1/edit', 'clients', 'edit'];
        yield 'POST /clients/1/delete' => ['POST', '/clients/1/delete', 'clients', 'delete'];
        yield 'GET /partners' => ['GET', '/partners', 'partners', 'partner'];
        yield 'GET /partners/info' => ['GET', '/partners/info', 'partners', 'pp'];
        yield 'GET /partners/purchase' => ['GET', '/partners/purchase', 'partners', 'pp_buy'];
        yield 'GET /catalog' => ['GET', '/catalog', 'catalog', 'list'];
        yield 'POST /catalog/add' => ['POST', '/catalog/add', 'catalog', 'add'];
        yield 'POST /catalog/1/edit' => ['POST', '/catalog/1/edit', 'catalog', 'edit'];
        yield 'POST /catalog/1/delete' => ['POST', '/catalog/1/delete', 'catalog', 'delete'];
        yield 'GET /trips' => ['GET', '/trips', 'trips', 'list'];
        yield 'POST /trips/add' => ['POST', '/trips/add', 'trips', 'add'];
        yield 'POST /trips/1/edit' => ['POST', '/trips/1/edit', 'trips', 'edit'];
        yield 'POST /trips/1/delete' => ['POST', '/trips/1/delete', 'trips', 'delete'];
        yield 'POST /trips/sell' => ['POST', '/trips/sell', 'trips', 'sell'];
        yield 'GET /trips/1/ticket-view' => ['GET', '/trips/1/ticket-view', 'trips', 'ticket_view'];
        yield 'GET /trips/1/ticket-pdf' => ['GET', '/trips/1/ticket-pdf', 'trips', 'ticket_pdf'];
        yield 'GET /trips/tickets-print' => ['GET', '/trips/tickets-print', 'trips', 'tickets_print'];
        yield 'POST /trips/1/ticket-status' => ['POST', '/trips/1/ticket-status', 'trips', 'update_ticket_status'];
        yield 'GET /trips/status-logs' => ['GET', '/trips/status-logs', 'trips', 'status_logs'];
        yield 'POST /trips/autoadd' => ['POST', '/trips/autoadd', 'trips', 'autoadd'];
        yield 'POST /trips/massadd' => ['POST', '/trips/massadd', 'trips', 'massadd'];
        yield 'POST /trips/clear-notifications' => ['POST', '/trips/clear-notifications', 'trips', 'clear_notifications'];
        yield 'GET /trips/guides-select' => ['GET', '/trips/guides-select', 'trips', 'get_guides_select'];
        yield 'GET /trips/transport-select' => ['GET', '/trips/transport-select', 'trips', 'get_transport_select'];
        yield 'GET /trips/select-list' => ['GET', '/trips/select-list', 'trips', 'get_trips_select'];
        yield 'GET /locations' => ['GET', '/locations', 'locations', 'list'];
        yield 'POST /locations/add' => ['POST', '/locations/add', 'locations', 'add'];
        yield 'POST /locations/1/edit' => ['POST', '/locations/1/edit', 'locations', 'edit'];
        yield 'POST /locations/1/delete' => ['POST', '/locations/1/delete', 'locations', 'delete'];
        yield 'GET /locations/map-upload' => ['GET', '/locations/map-upload', 'locations', 'map_upload'];
        yield 'GET /locations/repair' => ['GET', '/locations/repair', 'locations', 'repair'];
        yield 'GET /payments' => ['GET', '/payments', 'payments', 'cash'];
        yield 'POST /payments/add' => ['POST', '/payments/add', 'payments', 'add'];
        yield 'POST /payments/1/edit' => ['POST', '/payments/1/edit', 'payments', 'edit'];
        yield 'POST /payments/1/delete' => ['POST', '/payments/1/delete', 'payments', 'delete'];
        yield 'GET /promotions' => ['GET', '/promotions', 'promotions', 'list'];
        yield 'POST /promotions/add' => ['POST', '/promotions/add', 'promotions', 'add'];
        yield 'POST /promotions/1/edit' => ['POST', '/promotions/1/edit', 'promotions', 'edit'];
        yield 'POST /promotions/1/delete' => ['POST', '/promotions/1/delete', 'promotions', 'delete'];
        yield 'GET /promotions/campaigns' => ['GET', '/promotions/campaigns', 'promotions', 'list'];
        yield 'GET /promotions/outers' => ['GET', '/promotions/outers', 'promotions', 'promouters'];
        yield 'GET /inventory' => ['GET', '/inventory', 'inventory', 'list'];
        yield 'POST /inventory/add' => ['POST', '/inventory/add', 'inventory', 'add'];
        yield 'POST /inventory/1/edit' => ['POST', '/inventory/1/edit', 'inventory', 'edit'];
        yield 'POST /inventory/1/delete' => ['POST', '/inventory/1/delete', 'inventory', 'delete'];
        yield 'GET /inventory/entries' => ['GET', '/inventory/entries', 'inventory', 'list'];
        yield 'POST /inventory/entries/add' => ['POST', '/inventory/entries/add', 'inventory', 'add'];
        yield 'GET /inventory/sales' => ['GET', '/inventory/sales', 'inventory', 'list'];
        yield 'GET /notifications' => ['GET', '/notifications', 'notifications', 'set'];
        yield 'POST /notifications/send' => ['POST', '/notifications/send', 'notifications', 'send'];
        yield 'GET /notifications/log' => ['GET', '/notifications/log', 'notifications', 'log'];
        yield 'GET /statistics' => ['GET', '/statistics', 'statistics', 'stats'];
        yield 'GET /statistics/selling' => ['GET', '/statistics/selling', 'statistics', 'selling'];
        yield 'GET /statistics/partners' => ['GET', '/statistics/partners', 'statistics', 'partners'];
        yield 'GET /statistics/locations' => ['GET', '/statistics/locations', 'statistics', 'points'];
        yield 'GET /statistics/trips' => ['GET', '/statistics/trips', 'statistics', 'tripslist'];
        yield 'GET /statistics/tickets' => ['GET', '/statistics/tickets', 'statistics', 'ticketslist'];
        yield 'GET /statistics/notifications' => ['GET', '/statistics/notifications', 'statistics', 'sms'];
        yield 'GET /statistics/logs' => ['GET', '/statistics/logs', 'statistics', 'log'];
        yield 'GET /guides' => ['GET', '/guides', 'guides', 'list'];
        yield 'POST /guides/add' => ['POST', '/guides/add', 'guides', 'add'];
        yield 'POST /guides/1/edit' => ['POST', '/guides/1/edit', 'guides', 'edit'];
        yield 'POST /guides/1/delete' => ['POST', '/guides/1/delete', 'guides', 'delete'];
        yield 'GET /guides/report' => ['GET', '/guides/report', 'guides', 'report'];
        yield 'GET /transport' => ['GET', '/transport', 'transport', 'list'];
        yield 'POST /transport/add' => ['POST', '/transport/add', 'transport', 'add'];
        yield 'POST /transport/1/edit' => ['POST', '/transport/1/edit', 'transport', 'edit'];
        yield 'POST /transport/1/delete' => ['POST', '/transport/1/delete', 'transport', 'delete'];
        yield 'POST /api/v1/reserve' => ['POST', '/api/v1/reserve', 'api', 'reserve'];
        yield 'GET /api/v1/ticket' => ['GET', '/api/v1/ticket', 'api', 'ticket'];
        yield 'GET /api/v1/ticket2' => ['GET', '/api/v1/ticket2', 'api', 'ticket2'];
        yield 'GET /api/v1/tours' => ['GET', '/api/v1/tours', 'api', 'tours'];
        yield 'GET /api/v1/info' => ['GET', '/api/v1/info', 'api', 'info'];
        yield 'GET /api/v1/collection' => ['GET', '/api/v1/collection', 'api', 'collection'];
        yield 'POST /api/v1/log-in-out' => ['POST', '/api/v1/log-in-out', 'api', 'log_in_out'];
        yield 'POST /api/external/reserve' => ['POST', '/api/external/reserve', 'external-api', 'reserve'];
        yield 'POST /api/external/confirm' => ['POST', '/api/external/confirm', 'external-api', 'confirm'];
        yield 'GET /api/external/tours' => ['GET', '/api/external/tours', 'external-api', 'tours'];
        yield 'GET /api/external/ticket-info' => ['GET', '/api/external/ticket-info', 'external-api', 'get_ticket_info'];
        yield 'GET /api/external/ticket-url' => ['GET', '/api/external/ticket-url', 'external-api', 'get_ticket_url'];
        yield 'GET /api/external/locations' => ['GET', '/api/external/locations', 'external-api', 'get_locations'];
        yield 'POST /tech/update-tickets' => ['POST', '/tech/update-tickets', 'tech', 'update_tickets'];
        yield 'POST /tech/update-trips' => ['POST', '/tech/update-trips', 'tech', 'update_trips'];
    }

    #[DataProvider('allRoutesProvider')]
    public function testAllModuleRoutes(string $method, string $path, string $module, string $action): void
    {
        $client = static::createClient();
        $this->assertSkeleton($client, $method, $path, $module, $action);
    }

    private function assertSkeleton(object $client, string $method, string $path, string $module, string $action): void
    {
        $client->request($method, $path);
        self::assertResponseIsSuccessful(sprintf('Expected skeleton route %s/%s', $module, $action));
        $data = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertSame($module, $data['module'] ?? null);
        self::assertSame($action, $data['action'] ?? null);
        self::assertSame('skeleton', $data['status'] ?? null);
    }
}
