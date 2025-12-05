<?php

namespace Tests\Feature;

use App\Mail\TestMail;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendWelcomeEmailTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_send_welcome_email_successfully()
    {

        Mail::fake();
        $user = User::factory()->create([
            'name' => 'mmmm',
            'email' => 'mmmdata2022@gmail.com',
            'password' => Hash::make('20252025'),
        ]);

        $this->actingAs($user);

        $response = $this->post(route('mail'));
        $response->assertStatus(302);
        $response->assertRedirect(route('dashboard'));
        Mail::assertSent(TestMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }

    public function test_send_welcome_mail_without_login()
    {
        $response = $this->post(route('mail'), [
            'email' => 'mmmmdata2022@gmail.com',
        ]);
        $response->assertStatus(302);
        $response->assertRedirect(route('login'));
    }
    public function test_login_with_email_password_successfully()
    {
        $credentials = [
            'email' => 'mmmdata2022@gmail.com',
            'password' => '20252025'

        ];
        $response = $this->post(route('login'), $credentials);
        $this->assertCredentials($credentials);
        $this->assertAuthenticated();
        $response->assertStatus(302);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_event_create_successfully()
    {
        $credentials = [
            'email' => 'mmmdata2022@gmail.com',
            'password' => '20252025',
        ];
        $user = User::where('email', 'mmmdata2022@gmail.com')->firstOrFail();
        $response = $this->post(route('login'), $credentials);
        $this->assertCredentials($credentials);
        $this->assertAuthenticatedAs($user);
        $data = [
            'name' => 'haldi',
            'is_active' => '1',
        ];
        $response = $this->post(route('events.store'), $data);
        $response->assertStatus(302);
        $response->assertRedirect(route('events.create'));
        $response->assertSessionHas('success', 'Event add successfully');
        $this->assertDatabaseHas('events', ['name' => 'haldi']);
    }

    public function test_create_guest_successfully()
    {
        $credentials = [
            'email' => 'mmmdata2022@gmail.com',
            'password' => '20252025',
        ];
        $user = User::where('email', 'mmmdata2022@gmail.com')->first();
        $response = $this->post(route('login'), $credentials);
        $this->assertCredentials($credentials);
        $this->assertAuthenticatedAs($user);
        $data = [
            'name' => 'abc',
            'email' => 'abc@gmail.com',
            'phone' => '9876543210',
            'event_ids' => ['5'],
        ];
        $response = $this->post(route('guests.store'), $data);
        $response->assertStatus(302);
        $response->assertRedirect(route('guests.create'));
        $response->assertSessionHas('success', 'Invitation sent successfully');
        $this->assertDatabaseHas('guests', [
            'name' => 'abc'
        ]);
    }
}
