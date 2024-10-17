<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\FrontDesk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

class FrontDeskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $this->setRoles();
    }

    public function test_renders_successfully()
    {
        Livewire::test(FrontDesk::class)
            ->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_view_page()
    {
        $response = $this->get(route('admin.addadmin'));
        $response->assertStatus(302);
        
    }
    
    public function test_unauthorised_user_cannot_view_page()
    {
        $user = $this->createUser('guest');
        $response = $this->actingAs($user)->get(route('admin.addadmin'));
        $response->assertStatus(302);
    }

    public function test_authenticated_user_can_view_page()
    {
        $user = $this->createUser();
        $this->createUser('front desk', 3);
        $response = $this->actingAs($user)->get(route('admin.addadmin'));
        $response->assertSeeLivewire(FrontDesk::class);
    
        /* Livewire::test(FrontDesk::class)
            ->assertViewHas('users', function ($users) {
                return count($users) == 3;
            }); */
    }

    public function test_front_desk_user_is_created()
    {
        $data = [
            'form.name' => 'Test Name',
            'form.email' => fake()->unique()->safeEmail(),
            'form.phone' => fake()->phoneNumber(),
            'form.country' => fake()->country(),
            'form.gender' => 'female',
            'form.password'=> 'password',
            'form.password_confirmation' => 'password',
        ];
        $user = $this->createUser();
        $response = $this->actingAs($user)->get(route('admin.addadmin'));
        $response->assertSeeLivewire(FrontDesk::class);
        Livewire::test(FrontDesk::class)
                ->set($data)
                ->call('addFrontDesk');
        $latest = User::orderBy('id', 'desc')->first();
        $this->assertDatabaseHas('users', ['name' => $data['form.name'], 'email' => $data['form.email']]);
        $this->assertTrue($latest->hasRole('front desk'));
    }

    public function test_front_desk_user_is_not_created_when_validation_errors_exist()
    {
        $data = [
            'form.email' => fake()->unique()->safeEmail(),
            'form.phone' => fake()->phoneNumber(),
            'form.country' => fake()->country(),
            'form.gender' => 'female',
            'form.password'=> 'password',
        ];
        $user = $this->createUser();
        $response = $this->actingAs($user)->get(route('admin.addadmin'));
        $response->assertSeeLivewire(FrontDesk::class);
        $test = Livewire::test(FrontDesk::class)
                ->set($data)
                ->call('addFrontDesk');
        $test->assertHasErrors(['form.name', 'form.password']);
        $this->assertDatabaseMissing('users', ['email' => $data['form.email']]);
    }

    public function test_front_desk_user_is_updated()
    {
        $data = [
            'form.name' => 'Test Name',
            'form.email' => fake()->unique()->safeEmail(),
            'form.phone' => fake()->phoneNumber(),
            'form.country' => fake()->country(),
            'form.gender' => 'female',
            'form.password'=> 'password',
            'form.password_confirmation' => 'password',
        ];
        $admin = $this->createUser();
        $user = $this->createUser('front desk');
        $response = $this->actingAs($admin)->get(route('admin.addadmin'));
        $response->assertSeeLivewire(FrontDesk::class);
        Livewire::test(FrontDesk::class)
                ->set($data)
                ->dispatch('click-edit', ['id' => $user->id])
                ->call('updateFrontDesk');
        $user->refresh();
        $this->assertDatabaseHas('users', ['name' => $data['form.name'], 'email' => $data['form.email']]);
    }

    public function test_front_desk_user_can_be_deleted(): void
    {
        $admin = $this->createUser();
        $user = $this->createUser('front desk');

        Livewire::actingAs($admin)
            ->test(FrontDesk::class)->call('deleteUser', $user);
            
        $this->assertDatabaseMissing('users', ['name' => $user->name, 'id' => $user->id]);
        $this->assertDatabaseCount('users', 1);

    }

    private function setRoles()
    {
       Role::create(['name' => 'guest']);
       Role::create(['name' => 'admin']);
       Role::create(['name' => 'front desk']);
    }

    private function createUser($role = "admin", $count = 1)
    {
        if($count > 1){
            $users = User::factory($count)->create();
            foreach($users as $user){
                $user->assignRole($role);
            }
        }else{
            $user = User::factory()->create();
            $user->assignRole($role);
            return $user;

        }
    }
}
