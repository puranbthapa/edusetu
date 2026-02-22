<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Consultancy;
use App\Models\Student;
use App\Models\ConsultancyStudentLink;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApplicationPolicyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that students CANNOT create applications
     * 
     * 🚨 CRITICAL TEST - Enforces core business rule
     */
    public function test_student_cannot_create_application()
    {
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);

        $this->actingAs($student);

        $response = $this->post('/consultancy/applications/submit', [
            'student_id' => $student->student->id,
            'college_id' => 1,
            'course_id' => 1,
            'cover_letter' => 'Test',
        ]);

        // Should be forbidden
        $response->assertStatus(403);
    }

    /**
     * Test that verified consultancy CAN create applications
     */
    public function test_verified_consultancy_can_create_application()
    {
        $consultancyUser = User::factory()->create(['role' => 'consultancy']);
        $consultancy = Consultancy::factory()->create([
            'user_id' => $consultancyUser->id,
            'verification_status' => 'verified',
        ]);

        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create(['user_id' => $studentUser->id]);

        // Create accepted link
        ConsultancyStudentLink::create([
            'student_id' => $student->id,
            'consultancy_id' => $consultancy->id,
            'status' => 'accepted',
        ]);

        $this->actingAs($consultancyUser);

        $this->assertTrue($consultancyUser->can('create', \App\Models\Application::class));
    }

    /**
     * Test that unverified consultancy CANNOT create applications
     */
    public function test_unverified_consultancy_cannot_create_application()
    {
        $consultancyUser = User::factory()->create(['role' => 'consultancy']);
        Consultancy::factory()->create([
            'user_id' => $consultancyUser->id,
            'verification_status' => 'pending',
        ]);

        $this->actingAs($consultancyUser);

        $this->assertFalse($consultancyUser->can('create', \App\Models\Application::class));
    }
}
