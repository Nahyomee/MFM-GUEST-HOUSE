<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\RoomType;
use App\Models\RoomType as ModelsRoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoomTypeTest extends TestCase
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
        Livewire::test(RoomType::class)
            ->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_view_page()
    {
        $response = $this->get(route('admin.room-types'));
        $response->assertStatus(302);
        
    }
    
    public function test_unauthorised_user_cannot_view_page()
    {
        $user = $this->createUser('guest');
        $response = $this->actingAs($user)->get(route('admin.room-types'));
        $response->assertStatus(302);
    }

    public function test_authenticated_user_can_view_page()
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->get(route('admin.room-types'));
        $response->assertSeeLivewire(RoomType::class);
    
    }

    public function test_room_type_is_created()
    {
        $data = [
            'form.name' => 'Test Name',
        ];
        $admin = $this->createUser();
        Livewire::actingAs($admin)
                ->test(RoomType::class)
                ->set($data)
                ->call('addType');
        $this->assertDatabaseHas('room_types', ['name' => $data['form.name']]);
        $this->assertDatabaseCount('room_types', 1);
    }

    public function test_room_type_is_not_created_when_validation_errors_exist()
    {
        
        $admin = $this->createUser();
        $test = Livewire::actingAs($admin)
                ->test(RoomType::class)
                ->call('addType');
        $test->assertHasErrors(['form.name']);
        $this->assertDatabaseCount('room_types', 0);
    }

    public function test_room_type_can_be_deleted(): void
    {
        $admin = $this->createUser();
        $type = ModelsRoomType::factory()->create();
        Livewire::actingAs($admin)
            ->test(RoomType::class)
            ->call('deleteType', $type->id);
        $this->assertDatabaseCount('room_types', 0);
        $this->assertDatabaseMissing('room_types', ['name' => $type->name, 'id' => $type->id]);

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
