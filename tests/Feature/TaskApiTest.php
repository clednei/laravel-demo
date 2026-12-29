<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_required(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }

    public function test_crud_and_user_isolation(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $token = $first->createToken('test')->plainTextToken;
        $other = $second->createToken('test')->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];
        $this->postJson('/api/tasks', [], $headers)->assertUnprocessable();
        $id = $this->postJson('/api/tasks', ['title'=>'Estudar'], $headers)->assertCreated()->json('id');
        $this->getJson('/api/tasks', $headers)->assertJsonCount(1, 'data');
        $this->getJson('/api/tasks/'.$id, $headers)->assertOk()->assertJsonPath('title', 'Estudar');
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/tasks/'.$id, ['Authorization'=>'Bearer '.$other])->assertNotFound();
        $this->app['auth']->forgetGuards();
        $this->patchJson('/api/tasks/'.$id, ['completed'=>true], $headers)->assertOk()->assertJsonPath('completed', true);
        $this->deleteJson('/api/tasks/'.$id, [], $headers)->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id'=>$id]);
    }

    public function test_register_and_login(): void
    {
        $credentials = ['email'=>'demo@example.test', 'password'=>'senha-demo-123'];
        $this->postJson('/api/register', $credentials + ['name'=>'Demo'])->assertCreated()->assertJsonStructure(['token']);
        $this->postJson('/api/login', $credentials)->assertOk()->assertJsonStructure(['token']);
    }
}
