<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReportPageTest extends TestCase
{
    /**
     * Test that the report SPA page loads correctly.
     */
    public function test_report_page_returns_successful_response()
    {
        $response = $this->get('/report');
        $response->assertStatus(200);
        $response->assertSee('e‑GeRAI Report');
    }
}
