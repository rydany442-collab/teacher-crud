<?php

namespace Tests\Feature;

use App\Models\Teacher;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TeacherIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_renders_saved_teacher_details(): void
    {
        Teacher::create([
            'full_name' => 'Morgan Lee',
            'gender' => 'Female',
            'tel' => '555-0123',
        ]);

        $response = $this->get(route('teachers.index'));

        $response->assertOk()
            ->assertSee('Morgan Lee')
            ->assertSee('Female')
            ->assertSee('555-0123');
    }
}
