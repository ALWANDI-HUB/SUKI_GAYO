<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Certification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SukiGayoRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_return_200_ok(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/products')->assertStatus(200);
        $this->get('/articles')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
    }

    public function test_detail_pages_return_200_ok(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);
        $this->get('/products/' . $product->slug)->assertStatus(200);

        $article = Article::first();
        $this->assertNotNull($article);
        $this->get('/articles/' . $article->slug)->assertStatus(200);
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/articles')->assertRedirect('/login');
        $this->get('/admin/certifications')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_access_all_admin_pages(): void
    {
        $admin = User::first();
        $this->assertNotNull($admin);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/products')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/products/create')->assertStatus(200);

        $product = Product::first();
        $this->actingAs($admin)->get("/admin/products/{$product->id}/edit")->assertStatus(200);

        $this->actingAs($admin)->get('/admin/articles')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/articles/create')->assertStatus(200);

        $article = Article::first();
        $this->actingAs($admin)->get("/admin/articles/{$article->id}/edit")->assertStatus(200);

        $this->actingAs($admin)->get('/admin/certifications')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/certifications/create')->assertStatus(200);

        $cert = Certification::first();
        $this->actingAs($admin)->get("/admin/certifications/{$cert->id}/edit")->assertStatus(200);

        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200);
    }
}
