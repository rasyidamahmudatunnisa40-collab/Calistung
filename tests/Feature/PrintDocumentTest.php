<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PrintHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrintDocumentTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    /**
     * Test print document number generation and auto-increment.
     */
    public function test_print_document_number_generation()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        // 1. Unauthenticated request should fail
        $response = $this->postJson(route('print.generate'), ['document_type' => 'report']);
        $response->assertStatus(401);

        // 2. Generate first number for Admin
        $admin = User::where('role', 'admin')->firstOrFail();
        $response = $this->actingAs($admin)
            ->postJson(route('print.generate'), ['document_type' => 'report']);

        $response->assertStatus(200);
        $dateStr = now()->format('Ymd');
        $response->assertJson([
            'doc_no' => "RB-{$dateStr}-0001",
            'source' => 'Panel Admin',
        ]);

        // 3. Generate second number for the same Admin - should increment
        $response = $this->actingAs($admin)
            ->postJson(route('print.generate'), ['document_type' => 'report']);

        $response->assertStatus(200);
        $response->assertJson([
            'doc_no' => "RB-{$dateStr}-0002",
            'source' => 'Panel Admin',
        ]);

        // 4. Generate first number for Parent user - should be independent and start at 0001
        $parent = User::where('role', 'parent')->firstOrFail();
        $response = $this->actingAs($parent)
            ->postJson(route('print.generate'), ['document_type' => 'report']);

        $response->assertStatus(200);
        $response->assertJson([
            'doc_no' => "RB-{$dateStr}-0001",
            'source' => 'Panel Orang Tua',
        ]);
    }
}
