<?php

namespace Tests\Feature;

use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_category_filter(): void
    {
        $user = User::factory()->create();
        $first = Category::create(['name' => 'First category']);
        $second = Category::create(['name' => 'Second category']);
        $one = Product::create(['name' => 'First item', 'category_id' => $first->id, 'user_id' => $user->id, 'quantity' => 3, 'price' => 20]);
        Product::create(['name' => 'Second item', 'category_id' => $second->id, 'user_id' => $user->id, 'quantity' => 2, 'price' => 10]);

        $this->get('/')->assertOk()->assertSee('First item')->assertSee('Second item');
        $this->get('/products?category_id='.$first->id)->assertOk()->assertSee('First item')->assertDontSee('Second item');
        $this->get('/categories')->assertOk()->assertSee('First category');
        $this->get('/products/category/'.$first->id)->assertOk()->assertSee('First item')->assertDontSee('Second item');
        $this->get('/product/'.$one->id)->assertOk()->assertSee('First item');
    }

    public function test_only_admin_can_access_the_panel(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/login')->assertRedirect('/admin/login');
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);
        $this->assertGuest();
    }

    public function test_seeded_admin_can_log_in(): void
    {
        config(['admin.email' => 'boss@example.test', 'admin.password' => 'StrongTest123']);
        $this->seed();

        Livewire::test(Login::class)
            ->fillForm(['email' => 'boss@example.test', 'password' => 'StrongTest123'])
            ->call('authenticate')
            ->assertHasNoFormErrors();
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk();
    }

    private function admin(): User
    {
        return User::factory()->create()->forceFill(['is_admin' => true]);
    }

    public function test_category_crud_and_delete_protection(): void
    {
        $user = $this->admin();
        $this->actingAs($user);

        Livewire::test(ManageCategories::class)
            ->callAction(CreateAction::class, ['name' => 'Tools'])
            ->assertHasNoFormErrors();
        $category = Category::where('name', 'Tools')->firstOrFail();

        Livewire::test(ManageCategories::class)
            ->callAction(TestAction::make(EditAction::class)->table($category), ['name' => 'New tools'])
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'New tools']);

        $product = Product::create(['name' => 'Hammer', 'category_id' => $category->id, 'user_id' => $user->id, 'quantity' => 1, 'price' => 5]);
        Livewire::test(ManageCategories::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($category));
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $product->delete();
        Livewire::test(ManageCategories::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($category));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_product_crud(): void
    {
        $user = $this->admin();
        $category = Category::create(['name' => 'Tools']);
        $this->actingAs($user);

        Livewire::test(CreateProduct::class)
            ->fillForm(['name' => 'Hammer', 'category_id' => $category->id, 'quantity' => 2, 'price' => 15])
            ->call('create')
            ->assertHasNoFormErrors();
        $product = Product::where('name', 'Hammer')->firstOrFail();
        $this->assertSame($user->id, (int) $product->user_id);

        Livewire::test(CreateProduct::class)
            ->fillForm(['name' => '', 'quantity' => -1, 'price' => -1])
            ->call('create')
            ->assertHasFormErrors(['name', 'category_id', 'quantity', 'price']);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['quantity' => 5])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 5]);

        Livewire::test(ListProducts::class)
            ->assertCanSeeTableRecords([$product])
            ->callAction(TestAction::make(DeleteAction::class)->table($product));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
