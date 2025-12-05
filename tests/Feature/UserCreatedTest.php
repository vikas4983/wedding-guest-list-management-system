<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserCreatedTest extends TestCase
{
   // use RefreshDatabase;
    public function test_user_created_successfully()
    {
        $this->withoutMiddleware();
        $data = [
            'name'   => 'Vikas',
            'email'  => 'Vikas@gmail.com',
            'phone'  => '8770745851',
            'status' => '1',
        ];
        $response = $this->post(route('save'), $data);
        $response->assertStatus(302);
    }
}
