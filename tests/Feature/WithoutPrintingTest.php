<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WithoutPrintingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_fresh_schema_keeps_queue_tables_without_printing_tables(): void
    {
        foreach (['printers', 'printer_agents', 'print_jobs', 'print_job_events'] as $table) {
            $this->assertFalse(Schema::hasTable($table), $table);
        }

        foreach (['jobs', 'failed_jobs', 'job_batches', 'package_pickup_tokens'] as $table) {
            $this->assertTrue(Schema::hasTable($table), $table);
        }
    }

    public function test_printing_routes_are_absent_and_qr_routes_remain_available(): void
    {
        foreach (['printers.index', 'print-jobs.index', 'printer-agents.create', 'packages.ticket', 'packages.ticket.download', 'packages.print-ticket', 'api.print-agent.heartbeat'] as $name) {
            $this->assertFalse(Route::has($name), $name);
        }

        foreach (['packages.store', 'packages.pickup-qr.download', 'packages.regenerate-qr', 'pickup.show', 'pickup.deliver', 'packages.deliver'] as $name) {
            $this->assertTrue(Route::has($name), $name);
        }
    }

    public function test_removed_printing_endpoints_return_not_found(): void
    {
        $this->get('/printers')->assertNotFound();
        $this->get('/print-jobs')->assertNotFound();
        $this->postJson('/api/v1/print-agent/heartbeat')->assertNotFound();
    }
}
