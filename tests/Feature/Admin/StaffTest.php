<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\Staff;
use App\Models\Staff as ModelsStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StaffTest extends TestCase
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
        Livewire::test(Staff::class)
            ->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_view_page()
    {
        $response = $this->get(route('admin.staff'));
        $response->assertStatus(302);
        
    }
    
    public function test_unauthorised_user_cannot_view_page()
    {
        $user = $this->createUser('guest');
        $response = $this->actingAs($user)->get(route('admin.staff'));
        $response->assertStatus(302);
    }

    public function test_authenticated_user_can_view_page()
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->get(route('admin.staff'));
        $response->assertSeeLivewire(Staff::class);
    
        /* Livewire::test(Staff::class)
            ->assertViewHas('users', function ($users) {
                return count($users) == 3;
            }); */
    }

    public function test_staff_is_created()
    {
        $data = [
            'form.name' => 'Test Name',
            'form.phone' => fake()->phoneNumber(),
            'form.address' => fake()->address(),
            'form.role' => 'Housekeeping',
        ];
        $admin = $this->createUser();
        $response = $this->actingAs($admin)->get(route('admin.staff'));
        $response->assertSeeLivewire(Staff::class);
        Livewire::test(Staff::class)
                ->set($data)
                ->call('addStaff');
        $this->assertDatabaseHas('staff', ['name' => $data['form.name'], 'phone' => $data['form.phone']]);
        $this->assertDatabaseCount('staff', 1);
    }

    public function test_staff_is_not_created_when_validation_errors_exist()
    {
        $data = [
            'form.phone' => fake()->phoneNumber(),
            'form.address' => fake()->address(),
            'form.role' => 'Housekeeping',
        ];
        $admin = $this->createUser();
        $response = $this->actingAs($admin)->get(route('admin.staff'));
        $response->assertSeeLivewire(Staff::class);
        $test = Livewire::test(Staff::class)
                ->set($data)
                ->call('addStaff');
        $test->assertHasErrors(['form.name']);
        $this->assertDatabaseCount('staff', 0);
    }

    public function test_staff_can_be_deleted(): void
    {
        $admin = $this->createUser();
        $staff = ModelsStaff::factory()->create();
        Livewire::actingAs($admin)
            ->test(Staff::class)
            ->call('deleteStaff', params:  'ho');
            
        $this->assertDatabaseCount('staff', 0);
        $this->assertDatabaseMissing('staff', ['name' => $staff->name, 'id' => $staff->id]);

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
