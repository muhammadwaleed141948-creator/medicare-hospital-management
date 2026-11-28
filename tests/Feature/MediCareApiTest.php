<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Checks the JSON shapes the Flutter app parses (see lib/models/models.dart). */
class MediCareApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function token(): string
    {
        return $this->postJson('/api/login', [
            'email' => 'ahmed@medicare.com',
            'password' => 'password',
        ])->assertOk()->json('token');
    }

    public function test_login_rejects_wrong_password(): void
    {
        $this->postJson('/api/login', ['email' => 'ahmed@medicare.com', 'password' => 'nope'])
            ->assertStatus(401)
            ->assertJson(['message' => 'Invalid email or password']);
    }

    public function test_login_returns_token_and_user(): void
    {
        $this->postJson('/api/login', ['email' => 'ahmed@medicare.com', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'phone', 'role']]);
    }

    public function test_register_creates_user_and_returns_token(): void
    {
        $this->postJson('/api/register', [
            'name' => 'New Staff',
            'email' => 'new@medicare.com',
            'phone' => '0300-0000000',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertCreated()->assertJsonStructure(['token', 'user' => ['id', 'name']]);
    }

    public function test_protected_routes_require_a_token(): void
    {
        $this->getJson('/api/dashboard')->assertStatus(401)->assertJsonStructure(['message']);
    }

    public function test_dashboard_shape(): void
    {
        $this->withToken($this->token())->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'stats' => ['patients', 'appointments', 'doctors', 'beds'],
                'upcoming' => ['id', 'doctor', 'specialty', 'time', 'patient', 'room', 'notes'],
                'activities' => [['title', 'subtitle', 'time', 'type']],
                'weekly',
            ])
            ->assertJsonCount(7, 'weekly')
            ->assertJsonPath('stats.patients', 7)
            ->assertJsonPath('stats.doctors', 6)
            ->assertJsonPath('stats.beds', 28);
    }

    public function test_module_lists(): void
    {
        $token = $this->token();

        $this->withToken($token)->getJson('/api/patients')->assertOk()
            ->assertJsonCount(7, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'age', 'gender', 'phone', 'condition', 'last_visit', 'blood_group', 'ward']]]);

        $this->withToken($token)->getJson('/api/doctors')->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'specialty', 'experience', 'fee', 'phone', 'available']]]);

        $this->withToken($token)->getJson('/api/invoices')->assertOk()
            ->assertJsonStructure(['data' => [['id', 'number', 'patient', 'amount', 'status', 'date', 'description']]]);

        $this->withToken($token)->getJson('/api/prescriptions')->assertOk()
            ->assertJsonStructure(['data' => [['id', 'patient', 'doctor', 'date', 'medicines', 'notes']]]);
    }

    public function test_notifications_and_read_all(): void
    {
        $token = $this->token();

        $this->withToken($token)->getJson('/api/notifications')->assertOk()
            ->assertJsonStructure(['data' => [['id', 'title', 'body', 'time', 'read']]]);

        $this->withToken($token)->postJson('/api/notifications/read-all')->assertOk();

        $items = $this->withToken($token)->getJson('/api/notifications')->json('data');
        $this->assertTrue(collect($items)->every(fn ($n) => $n['read'] === true));
    }

    public function test_chat_roundtrip(): void
    {
        $token = $this->token();

        $this->withToken($token)->postJson('/api/chat/messages', ['text' => 'Hello team'])
            ->assertCreated()
            ->assertJsonPath('message.text', 'Hello team')
            ->assertJsonPath('message.mine', true);

        $last = collect($this->withToken($token)->getJson('/api/chat/messages')->assertOk()->json('data'))->last();
        $this->assertSame('Hello team', $last['text']);
    }

    public function test_unknown_appointment_returns_json_404(): void
    {
        $this->withToken($this->token())->getJson('/api/appointments/99999')
            ->assertStatus(404)->assertJsonStructure(['message']);
    }
}
