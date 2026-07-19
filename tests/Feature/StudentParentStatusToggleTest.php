<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\ParentDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentParentStatusToggleTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    /**
     * Test admin can toggle student status.
     */
    public function test_admin_can_toggle_student_status()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $admin = User::where('role', 'admin')->first();
        $student = Student::first();

        // Ensure status is Aktif initially
        $student->update(['status' => 'Aktif']);

        $response = $this->actingAs($admin)
            ->post(route('admin.students.toggle-status', $student->id));

        $response->assertRedirect(route('admin.students'));
        $student->refresh();
        $this->assertEquals('Tidak Aktif', $student->status);

        // Toggle back to Aktif
        $response = $this->actingAs($admin)
            ->post(route('admin.students.toggle-status', $student->id));

        $response->assertRedirect(route('admin.students'));
        $student->refresh();
        $this->assertEquals('Aktif', $student->status);
    }

    /**
     * Test admin can toggle parent status.
     */
    public function test_admin_can_toggle_parent_status()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $admin = User::where('role', 'admin')->first();
        $parent = ParentDetail::first();

        // Ensure status is Aktif initially
        $parent->update(['status' => 'Aktif']);

        $response = $this->actingAs($admin)
            ->post(route('admin.parents.toggle-status', $parent->id));

        $response->assertRedirect(route('admin.parents'));
        $parent->refresh();
        $this->assertEquals('Tidak Aktif', $parent->status);

        // Toggle back to Aktif
        $response = $this->actingAs($admin)
            ->post(route('admin.parents.toggle-status', $parent->id));

        $response->assertRedirect(route('admin.parents'));
        $parent->refresh();
        $this->assertEquals('Aktif', $parent->status);
    }
}
