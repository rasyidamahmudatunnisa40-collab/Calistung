<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherStatusTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    /**
     * Test active teacher can login successfully.
     */
    public function test_active_teacher_can_login()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $teacher = User::where('role', 'teacher')->firstOrFail();
        $teacher->update(['status' => 'Aktif']);

        $response = $this->post('/login', [
            'email' => $teacher->email,
            'password' => '12345',
            'role' => 'guru',
        ]);

        $response->assertRedirect(route('teacher.dashboard'));
    }

    /**
     * Test inactive teacher cannot login.
     */
    public function test_inactive_teacher_is_blocked()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $teacher = User::where('role', 'teacher')->first();
        $teacher->update(['status' => 'Tidak Aktif']);

        $response = $this->post('/login', [
            'email' => $teacher->email,
            'password' => '12345',
            'role' => 'guru',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertTrue(session()->get('errors')->has('email'));
        $this->assertStringContainsString(
            'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.',
            session()->get('errors')->first('email')
        );
    }

    /**
     * Test active teacher session is terminated when status is changed to Tidak Aktif.
     */
    public function test_inactive_teacher_session_is_terminated()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $teacher = User::where('role', 'teacher')->first();
        $teacher->update(['status' => 'Aktif']);

        // Authenticate teacher
        $this->actingAs($teacher);

        // Turn them to inactive
        $teacher->update(['status' => 'Tidak Aktif']);

        // Access dashboard
        $response = $this->get(route('teacher.dashboard'));

        // Should be logged out and redirected to login page
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email']);
        $this->assertFalse(\Auth::check());
    }

    /**
     * Test admin can toggle teacher status.
     */
    public function test_admin_can_toggle_teacher_status()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $admin = User::where('role', 'admin')->first();
        $teacher = User::where('role', 'teacher')->first();

        // Starts as Aktif
        $teacher->update(['status' => 'Aktif']);

        $response = $this->actingAs($admin)
            ->post(route('admin.teachers.toggle-status', $teacher->id));

        $response->assertRedirect(route('admin.teachers'));
        $teacher->refresh();
        $this->assertEquals('Tidak Aktif', $teacher->status);

        // Toggle back to Aktif
        $response = $this->actingAs($admin)
            ->post(route('admin.teachers.toggle-status', $teacher->id));

        $response->assertRedirect(route('admin.teachers'));
        $teacher->refresh();
        $this->assertEquals('Aktif', $teacher->status);
    }
}
