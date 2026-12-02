<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpgPortalTest extends TestCase
{
    public function test_public_portal_pages_return_200(): void
    {
        $routes = [
            '/',
            '/profil/tentang-upg',
            '/profil/hubungi-upg-kkp',
            '/publikasi/informasi',
            '/publikasi/mengenal-gratifikasi',
            '/publikasi/infografis',
            '/publikasi/video-gratifikasi',
            '/unduh',
            '/faq',
            '/faq/contoh-kasus',
            '/cari?q=gratifikasi',
            '/halaman/kebijakan-privasi',
            '/halaman/ketentuan-penggunaan',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed asserting 200 for {$uri}");
        }
    }

    public function test_admin_pages_require_authentication_and_work_when_logged_in(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200);

        $admin = User::where('username', 'adminupg')->firstOrFail();

        $adminRoutes = [
            '/admin',
            '/admin/articles',
            '/admin/articles/create',
            '/admin/categories',
            '/admin/faqs',
            '/admin/faqs/create',
            '/admin/downloads',
            '/admin/downloads/create',
            '/admin/media',
            '/admin/media/create',
            '/admin/inquiries',
            '/admin/users',
            '/admin/settings',
        ];

        foreach ($adminRoutes as $uri) {
            $response = $this->actingAs($admin)->get($uri);
            $response->assertStatus(200, "Failed asserting 200 for admin route {$uri}");
        }
    }

    public function test_admin_theme_switcher_has_the_javascript_hook(): void
    {
        $admin = User::where('username', 'adminupg')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('dropdown-style-switcher')
            ->assertSee('nav-theme-text');
    }

    public function test_only_super_admins_can_access_user_management_and_site_settings(): void
    {
        $user = User::factory()->create([
            'username' => 'role-test-' . uniqid(),
            'role' => 'editor',
        ]);

        try {
            $this->actingAs($user)
                ->get('/admin')
                ->assertOk()
                ->assertDontSee(route('admin.users.index'), false)
                ->assertDontSee(route('admin.settings.index'), false)
                ->assertDontSee('Pengaturan Situs');

            $this->get('/admin/users')->assertForbidden();
            $this->post('/admin/users')->assertForbidden();
            $this->get('/admin/settings')->assertForbidden();
            $this->put('/admin/settings')->assertForbidden();
        } finally {
            $user->delete();
        }
    }

    public function test_article_cover_image_is_displayed_on_detail_page(): void
    {
        Storage::fake('public');

        $admin = User::where('username', 'adminupg')->firstOrFail();
        $category = Category::where('type', 'article')->firstOrFail();
        $slug = 'test-cover-image-' . uniqid();

        try {
            $this->actingAs($admin)->post('/admin/articles', [
                'category_id' => $category->id,
                'title' => 'Artikel Uji Gambar Sampul',
                'slug' => $slug,
                'content' => '<p>Konten uji.</p>',
                'is_published' => '1',
                'featured_image_file' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            ])->assertRedirect('/admin/articles');

            $article = Article::where('slug', $slug)->firstOrFail();
            $this->assertNotNull($article->featured_image);
            Storage::disk('public')->assertExists($article->featured_image);
            $this->actingAs($admin)->get('/admin/articles/' . $article->id . '/edit')
                ->assertOk()
                ->assertSee('Hapus');

            $this->get('/artikel/' . $article->slug)
                ->assertStatus(200)
                ->assertSee($article->image_url, false);

            $oldImage = $article->featured_image;
            $this->actingAs($admin)->put('/admin/articles/' . $article->id, [
                'category_id' => $category->id,
                'title' => 'Artikel Uji Gambar Sampul Edited',
                'slug' => $slug,
                'content' => '<p>Konten uji diperbarui.</p>',
                'is_published' => '1',
                'featured_image_file' => UploadedFile::fake()->image('cover-new.jpg', 800, 600),
            ])->assertRedirect('/admin/articles');

            $article->refresh();
            $this->assertNotSame($oldImage, $article->featured_image);
            Storage::disk('public')->assertMissing($oldImage);
            Storage::disk('public')->assertExists($article->featured_image);

            $this->get('/artikel/' . $article->slug)
                ->assertStatus(200)
                ->assertSee($article->image_url, false);

            $imageToRemove = $article->featured_image;
            $this->actingAs($admin)->delete('/admin/articles/' . $article->id . '/featured-image')
                ->assertRedirect();

            $article->refresh();
            $this->assertNull($article->featured_image);
            Storage::disk('public')->assertMissing($imageToRemove);
        } finally {
            Article::where('slug', $slug)->delete();
        }
    }

    public function test_article_detail_links_to_previous_and_next_published_articles(): void
    {
        $category = Category::where('type', 'article')->firstOrFail();
        $slugPrefix = 'article-navigation-' . uniqid();

        DB::beginTransaction();

        try {
            $previous = Article::create([
                'category_id' => $category->id,
                'title' => 'Artikel Navigasi Sebelumnya',
                'slug' => "{$slugPrefix}-previous",
                'content' => '<p>Konten.</p>',
                'is_published' => true,
                'published_at' => '2037-12-31 00:00:00',
            ]);
            $current = Article::create([
                'category_id' => $category->id,
                'title' => 'Artikel Navigasi Saat Ini',
                'slug' => "{$slugPrefix}-current",
                'content' => '<p>Konten.</p>',
                'is_published' => true,
                'published_at' => '2037-12-30 00:00:00',
            ]);
            $next = Article::create([
                'category_id' => $category->id,
                'title' => 'Artikel Navigasi Berikutnya',
                'slug' => "{$slugPrefix}-next",
                'content' => '<p>Konten.</p>',
                'is_published' => true,
                'published_at' => '2037-12-29 00:00:00',
            ]);
            Article::create([
                'category_id' => $category->id,
                'title' => 'Artikel Navigasi Belum Terbit',
                'slug' => "{$slugPrefix}-unpublished",
                'content' => '<p>Konten.</p>',
                'is_published' => false,
                'published_at' => '2037-12-31 12:00:00',
            ]);

            $this->get(route('articles.show', $current->slug))
                ->assertOk()
                ->assertSee('Sebelumnya')
                ->assertSee('Berikutnya')
                ->assertSee(route('articles.show', $previous->slug), false)
                ->assertSee(route('articles.show', $next->slug), false)
                ->assertDontSee('Artikel Navigasi Belum Terbit');
        } finally {
            DB::rollBack();
        }
    }

    public function test_faq_and_case_sort_order_shifts_cleanly_on_create_and_update(): void
    {
        $admin = User::where('username', 'adminupg')->firstOrFail();

        DB::beginTransaction();

        try {
            $firstFaq = Faq::where('category_type', 'faq')->orderBy('sort_order')->orderBy('id')->first();
            $initialCount = Faq::where('category_type', 'faq')->count();

            // Create a new FAQ at sort_order = 1; it should take priority 1 and shift existing items down
            $this->actingAs($admin)->post('/admin/faqs', [
                'category_type' => 'faq',
                'question' => 'FAQ Prioritas Baru Test',
                'answer' => '<p>Jawaban uji prioritas.</p>',
                'sort_order' => 1,
                'is_published' => '1',
            ])->assertRedirect('/admin/faqs');

            $created = Faq::where('question', 'FAQ Prioritas Baru Test')->firstOrFail();
            $this->assertSame(1, (int) $created->sort_order);

            if ($firstFaq) {
                $firstFaq->refresh();
                $this->assertSame(2, (int) $firstFaq->sort_order);
            }

            $orders = Faq::where('category_type', 'faq')
                ->orderBy('sort_order')
                ->pluck('sort_order')
                ->map(fn ($v) => (int) $v)
                ->all();
            $this->assertSame(range(1, $initialCount + 1), $orders);

            // Create another FAQ at sort_order = 2 and then edit the first to move to sort_order = 2
            $this->actingAs($admin)->post('/admin/faqs', [
                'category_type' => 'faq',
                'question' => 'FAQ Kedua Test',
                'answer' => '<p>Jawaban kedua.</p>',
                'sort_order' => 2,
                'is_published' => '1',
            ])->assertRedirect('/admin/faqs');

            $secondCreated = Faq::where('question', 'FAQ Kedua Test')->firstOrFail();
            $this->assertSame(2, (int) $secondCreated->sort_order);
            if ($firstFaq) {
                $firstFaq->refresh();
                $this->assertSame(3, (int) $firstFaq->sort_order);
            }

            // Edit secondCreated from sort_order = 2 to sort_order = 1 -> created shifts to 2
            $this->actingAs($admin)->put('/admin/faqs/' . $secondCreated->id, [
                'category_type' => 'faq',
                'question' => 'FAQ Kedua Test',
                'answer' => '<p>Jawaban kedua.</p>',
                'sort_order' => 1,
                'is_published' => '1',
            ])->assertRedirect('/admin/faqs');

            $secondCreated->refresh();
            $created->refresh();
            $this->assertSame(1, (int) $secondCreated->sort_order);
            $this->assertSame(2, (int) $created->sort_order);

            $updatedOrders = Faq::where('category_type', 'faq')
                ->orderBy('sort_order')
                ->pluck('sort_order')
                ->map(fn ($v) => (int) $v)
                ->all();
            $this->assertSame(range(1, $initialCount + 2), $updatedOrders);
        } finally {
            DB::rollBack();
        }
    }

    public function test_seo_meta_robots_and_open_graph_tags_are_configured_for_production(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<meta name="robots" content="index, follow" />', false)
            ->assertSee('property="og:image" content="http', false)
            ->assertSee('id="homeInfografisModal"', false);

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow" />', false)
            ->assertSee('Portal Pengelola Resmi');

        $this->get('/cari?q=gratifikasi')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow" />', false)
            ->assertSee('upg-search-clear', false);

        $this->get('/unduh?q=gratifikasi')
            ->assertOk()
            ->assertSee('upg-search-clear', false);
    }

    public function test_custom_404_error_page_renders_branded_navigation_and_search(): void
    {
        $this->get('/halaman-tidak-ditemukan-' . uniqid())
            ->assertNotFound()
            ->assertSee('Halaman Tidak Tersedia')
            ->assertSee('Kembali ke Beranda')
            ->assertSee('<meta name="robots" content="noindex, nofollow" />', false);
    }

    public function test_admin_sidebar_marks_current_section_as_active_on_all_pages(): void
    {
        $admin = User::where('username', 'adminupg')->firstOrFail();

        $cases = [
            '/admin' => 'Dashboard',
            '/admin/articles' => 'Artikel & Berita',
            '/admin/articles/create' => 'Artikel & Berita',
            '/admin/categories' => 'Kategori',
            '/admin/faqs' => 'FAQ & Contoh Kasus',
            '/admin/faqs/create' => 'FAQ & Contoh Kasus',
            '/admin/downloads' => 'Dokumen Unduh',
            '/admin/media' => 'Infografis & Video',
            '/admin/inquiries' => 'Konsultasi Masuk',
            '/admin/users' => 'Pengguna Admin',
            '/admin/settings' => 'Pengaturan Situs',
        ];

        foreach ($cases as $uri => $expectedLabel) {
            $html = $this->actingAs($admin)->get($uri)->assertOk()->getContent();
            $this->assertMatchesRegularExpression(
                '/<li class="menu-item active">\s*<a[^>]*>[\s\S]*?' . preg_quote(e($expectedLabel), '/') . '/u',
                $html,
                "Expected sidebar item '{$expectedLabel}' to be active on {$uri}"
            );
        }
    }

    public function test_login_rate_limiter_blocks_repeated_failed_attempts(): void
    {
        $login = 'ratelimit-test-' . uniqid();
        $throttleKey = 'admin-login:' . strtolower($login) . '|127.0.0.1';
        RateLimiter::clear($throttleKey);

        try {
            for ($i = 0; $i < 5; $i++) {
                $this->post('/admin/login', [
                    'login' => $login,
                    'password' => 'salah-sekali',
                ])->assertSessionHasErrors('login');
            }

            $response = $this->post('/admin/login', [
                'login' => $login,
                'password' => 'salah-sekali',
            ]);

            $response->assertSessionHasErrors('login');
            $this->assertStringContainsString('Terlalu banyak percobaan masuk', session('errors')->first('login'));
        } finally {
            RateLimiter::clear($throttleKey);
        }
    }

    public function test_contact_honeypot_ignores_bot_submissions_without_saving(): void
    {
        $before = Inquiry::count();

        $this->post('/profil/hubungi-upg-kkp', [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.invalid',
            'subject' => 'Promo Spam',
            'message' => 'Ini adalah pesan spam otomatis dari bot.',
            'website' => 'https://spam.example',
        ])->assertRedirect('/profil/hubungi-upg-kkp');

        $this->assertSame($before, Inquiry::count());
    }

    public function test_authenticated_user_can_update_own_profile_and_password(): void
    {
        $user = User::factory()->create([
            'username' => 'profile-test-' . uniqid(),
            'role' => 'editor',
            'password' => Hash::make('OldPassword123'),
        ]);

        try {
            $this->actingAs($user)->get('/admin/profile')->assertOk()->assertSee('Ubah Password Mandiri');

            $this->actingAs($user)->put('/admin/profile', [
                'name' => 'Editor Diperbarui',
                'email' => $user->email,
            ])->assertRedirect('/admin/profile');

            $this->assertSame('Editor Diperbarui', $user->fresh()->name);

            // Wrong current password should fail
            $this->actingAs($user)->put('/admin/profile/password', [
                'current_password' => 'SalahPassword',
                'password' => 'NewPassword456',
                'password_confirmation' => 'NewPassword456',
            ])->assertSessionHasErrors('current_password', null, 'password');

            // Valid current password should update
            $this->actingAs($user)->put('/admin/profile/password', [
                'current_password' => 'OldPassword123',
                'password' => 'NewPassword456',
                'password_confirmation' => 'NewPassword456',
            ])->assertRedirect('/admin/profile');

            $this->assertTrue(Hash::check('NewPassword456', $user->fresh()->password));
        } finally {
            $user->delete();
        }
    }

    public function test_dynamic_sitemap_xml_returns_valid_xml_with_public_urls(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false);
        $response->assertSee(route('home'), false);
        $response->assertSee(route('downloads.index'), false);
    }

    public function test_admin_can_quick_toggle_publish_status_for_article_and_faq(): void
    {
        $admin = User::where('username', 'adminupg')->firstOrFail();

        DB::beginTransaction();

        try {
            $article = Article::firstOrFail();
            $initialArticleState = (bool) $article->is_published;

            $this->actingAs($admin)
                ->patch(route('admin.articles.toggle-publish', $article))
                ->assertRedirect();

            $this->assertSame(! $initialArticleState, (bool) $article->fresh()->is_published);

            $faq = Faq::firstOrFail();
            $initialFaqState = (bool) $faq->is_published;

            $this->actingAs($admin)
                ->patch(route('admin.faqs.toggle-publish', $faq))
                ->assertRedirect();

            $this->assertSame(! $initialFaqState, (bool) $faq->fresh()->is_published);
        } finally {
            DB::rollBack();
        }
    }
}
