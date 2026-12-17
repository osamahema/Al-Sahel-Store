<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_registration_login_and_logout(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
        $this->post('/register', [
            'name' => 'Test Student', 'email' => 'student@example.test',
            'password' => 'StrongTest123', 'password_confirmation' => 'StrongTest123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->post('/login', [
            'email' => 'student@example.test', 'password' => 'StrongTest123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_category_and_product_crud_and_ownership(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user);
        $this->get('/admin/categories/create')->assertOk();
        $this->post('/admin/categories', ['name' => 'Tools'])->assertRedirect('/admin/categories');
        $category = Category::where('name', 'Tools')->firstOrFail();
        $this->get('/admin/categories/'.$category->id.'/edit')->assertOk();
        $this->put('/admin/categories/'.$category->id, ['name' => 'New tools'])->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'New tools']);
        $this->get('/admin/products/create')->assertOk();
        $data = ['name' => 'Hammer', 'category_id' => $category->id, 'quantity' => 2, 'price' => 15, 'description' => 'Example'];
        $this->post('/admin/products', $data)->assertRedirect('/admin/products');
        $product = Product::where('name', 'Hammer')->firstOrFail();
        $this->assertSame($user->id, $product->user_id);
        $this->get('/admin/products')->assertOk()->assertSee('Hammer');
        $this->get('/admin/products/'.$product->id.'/edit')->assertOk();
        $this->put('/admin/products/'.$product->id, array_merge($data,['quantity' => 5]))->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 5]);
        $this->delete('/admin/categories/'.$category->id)->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->actingAs($other)->get('/admin/products')->assertOk()->assertDontSee('Hammer');
        $this->get('/admin/products/'.$product->id.'/edit')->assertNotFound();
        $this->put('/admin/products/'.$product->id, $data)->assertNotFound();
        $this->delete('/admin/products/'.$product->id)->assertNotFound();
        $this->actingAs($user)->delete('/admin/products/'.$product->id)->assertRedirect('/admin/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->delete('/admin/categories/'.$category->id)->assertRedirect('/admin/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
