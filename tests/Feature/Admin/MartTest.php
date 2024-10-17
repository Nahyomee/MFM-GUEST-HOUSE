<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\MartItem;
use App\Models\MartItem as ModelsMartItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use Illuminate\Support\Str;

class MartTest extends TestCase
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
        Livewire::test(MartItem::class)
            ->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_view_page()
    {
        $response = $this->get(route('admin.mini-mart'));
        $response->assertStatus(302);
        
    }
    
    public function test_unauthorised_user_cannot_view_page()
    {
        $user = $this->createUser('guest');
        $response = $this->actingAs($user)->get(route('admin.mini-mart'));
        $response->assertStatus(302);
    }

    public function test_authenticated_user_can_view_page()
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->get(route('admin.mini-mart'));
        $response->assertSeeLivewire(MartItem::class);
    
        /* Livewire::test(MartItem::class)
            ->assertViewHas('users', function ($users) {
                return count($users) == 3;
            }); */
    }

    public function test_item_is_created()
    {
        $data = [
            'form.name' => fake()->word,
            'form.price' => fake()->numberBetween(1000,5000),
            'form.quantity' => fake()->numberBetween(1, 50),
            'form.description' => fake()->text,
        ];
        Storage::fake('public');
        $file = UploadedFile::fake()->image('item.png');

        $user = $this->createUser();
        $test = Livewire::actingAs($user)
                    ->test(MartItem::class)
                    ->set($data)
                    ->set('form.image', $file)
                    ->call('addItem');

        $this->assertDatabaseHas('mart_items', ['name' => $data['form.name']]);
        $this->assertDatabaseCount('mart_items', 1);
        Storage::disk('public')->assertExists('items/'.Str::slug($data['form.name']));

    }

    public function test_item_is_not_created_when_validation_errors_exist()
    {
        $data = [
            'form.price' => fake()->numberBetween(1000,5000),
            'form.quantity' => fake()->numberBetween(1, 50),
            'form.description' => fake()->text,
        ];
        $user = $this->createUser();
        $test = Livewire::actingAs($user)
                ->test(MartItem::class)
                ->set($data)
                ->call('addItem');
        $test->assertHasErrors(['form.name']);
        $this->assertDatabaseCount('mart_items', 0);
    } 

    public function test_item_is_updated()
    {
        $data = [
            'form.name' => fake()->word,
            'form.price' => fake()->numberBetween(1000,5000),
            'form.quantity' => fake()->numberBetween(1, 50),
            'form.description' => fake()->text,
        ];
        $admin = $this->createUser();
        $item = ModelsMartItem::factory()->create();
        Livewire::actingAs($admin)
                ->test(MartItem::class)
                ->set($data)
                ->dispatch('edit-mart', ['id' => $item->id])
                ->call('updateItem');
        $this->assertDatabaseHas('mart_items', ['name' => $data['form.name']]);
    }

    public function test_item_can_be_deleted(): void
    {
        $admin = $this->createUser();
        $item = ModelsMartItem::factory()->create();

        Livewire::actingAs($admin)
            ->test(MartItem::class)
            ->call('deleteItem', $item);
            
        $this->assertDatabaseMissing('mart_items', ['name' => $item->name, 'id' => $item->id]);
        $this->assertDatabaseCount('mart_items', 0);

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
