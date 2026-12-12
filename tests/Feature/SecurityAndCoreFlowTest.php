<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Attendee;
use App\Models\HeroBanner;
use App\Models\Prize;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndCoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_unprotected_foo_route_is_removed(): void
    {
        $this->get('/foo')->assertStatus(404);
    }

    public function test_tenant_cannot_access_or_modify_another_tenants_sale(): void
    {
        $userA = User::factory()->create(['role' => 'tenant']);
        $tenantA = Tenant::create([
            'user_id' => $userA->id,
            'tenant_name' => 'Tenan A',
            'category' => 'makanan',
            'phone_number' => '08111111111',
            'sales_input_method' => 'total',
        ]);
        $saleA = Sale::create([
            'tenant_id' => $tenantA->id,
            'tenant_sale_id' => 1,
            'amount' => 50000,
            'sale_date' => config('event.dates.1'),
        ]);

        $userB = User::factory()->create(['role' => 'tenant']);
        Tenant::create([
            'user_id' => $userB->id,
            'tenant_name' => 'Tenan B',
            'category' => 'makanan',
            'phone_number' => '08222222222',
            'sales_input_method' => 'total',
        ]);

        $this->actingAs($userB)->get(route('tenant.sales.show', $saleA))->assertStatus(403);
        $this->actingAs($userB)->get(route('tenant.sales.edit', $saleA))->assertStatus(403);
        $this->actingAs($userB)->put(route('tenant.sales.update', $saleA), [
            'day' => 1,
            'amount' => 99999,
        ])->assertStatus(403);
        $this->actingAs($userB)->delete(route('tenant.sales.destroy', $saleA))->assertStatus(403);

        $this->assertDatabaseHas('sales', ['id' => $saleA->id, 'amount' => 50000]);
    }

    public function test_admin_can_create_tenant_with_standardized_category_and_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.tenan.store'), [
            'name' => 'Pemilik Tenan',
            'tenant_name' => 'Kedai MJE',
            'category' => 'makanan',
            'phone_number' => '081234567890',
            'email' => 'kedai@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'target_day_1' => 100000,
        ]);

        $response->assertRedirect(route('admin.tenan.index'));
        $this->assertDatabaseHas('users', ['email' => 'kedai@example.com', 'role' => 'tenant']);
        $this->assertDatabaseHas('tenants', [
            'tenant_name' => 'Kedai MJE',
            'category' => 'makanan',
            'phone_number' => '081234567890',
        ]);
    }

    public function test_lottery_draw_respects_prize_quantity_and_hides_pii_in_attendees_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $prize = Prize::create([
            'name' => 'Sepeda Listrik',
            'description' => 'Hadiah Utama',
            'category' => 'utama',
            'quantity' => 1,
        ]);

        $attendee1 = Attendee::create([
            'name' => 'Peserta Satu',
            'full_address' => 'Jl. Rahasia No. 1',
            'regency' => 'Sleman',
            'phone_number' => '081234500001',
            'age' => 25,
            'jobs' => 'Wiraswasta',
            'token' => 'MJE-0000001',
        ]);
        $attendee2 = Attendee::create([
            'name' => 'Peserta Dua',
            'full_address' => 'Jl. Rahasia No. 2',
            'regency' => 'Bantul',
            'phone_number' => '081234500002',
            'age' => 30,
            'jobs' => 'Guru',
            'token' => 'MJE-0000002',
        ]);
        Attendance::create(['attendee_id' => $attendee1->id, 'day' => 1]);
        Attendance::create(['attendee_id' => $attendee2->id, 'day' => 1]);

        $firstDraw = $this->actingAs($admin)->postJson(route('admin.lottery.draw', $prize));
        $firstDraw->assertStatus(200)->assertJson(['success' => true]);

        $payload = $firstDraw->json();
        $this->assertArrayNotHasKey('phone_number', $payload['attendees'][0]);
        $this->assertArrayNotHasKey('full_address', $payload['attendees'][0]);

        $secondDraw = $this->actingAs($admin)->postJson(route('admin.lottery.draw', $prize));
        $secondDraw->assertStatus(422)->assertJson(['success' => false]);
    }

    public function test_admin_can_upload_multiple_hero_banners_and_home_displays_active_ones(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.banners.store'), [
            'images' => [
                UploadedFile::fake()->image('banner1.jpg', 1200, 600),
                UploadedFile::fake()->image('banner2.jpg', 1200, 600),
            ],
            'title' => 'Banner Promo MJE',
            'fit_mode' => 'contain',
            'sort_order' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.banners.index'));
        $this->assertDatabaseCount('hero_banners', 2);

        $banner = HeroBanner::first();
        Storage::disk('public')->assertExists($banner->image_path);

        $this->get('/')->assertStatus(200)->assertSee('Banner Promo MJE');

        $this->actingAs($admin)->patch(route('admin.banners.toggle', $banner))
            ->assertRedirect(route('admin.banners.index'));
        $this->assertFalse($banner->fresh()->is_active);

        $this->actingAs($admin)->delete(route('admin.banners.destroy', $banner))
            ->assertRedirect(route('admin.banners.index'));
        $this->assertDatabaseCount('hero_banners', 1);
    }

    public function test_all_public_menu_pages_render_with_shared_header(): void
    {
        foreach (['/', '/register-event', '/cetak-tiket', '/cek-undian', '/portal-berita'] as $url) {
            $this->get($url)->assertStatus(200)->assertSee('id="main-header"', false);
        }
    }

    public function test_group_registration_with_pin_enforces_phone_limit_and_pin_on_ticket_lookup(): void
    {
        // PIN kurang dari 6 karakter harus gagal
        $this->post(route('event.register.submit'), [
            'registration_mode' => 'single',
            'phone_number' => '081234567890',
            'ticket_pin' => '12345',
            'regency' => 'Kota Yogyakarta',
            'full_address' => 'Jl. Malioboro No. 1',
            'participants' => [
                ['name' => 'Budi Santoso', 'jobs' => 'Karyawan Swasta', 'age' => 28],
            ],
        ])->assertSessionHasErrors('ticket_pin');

        // Daftar rombongan 2 orang dengan PIN valid (>= 6 karakter)
        $response = $this->post(route('event.register.submit'), [
            'registration_mode' => 'group',
            'phone_number' => '081234567890',
            'ticket_pin' => 'rahasia123',
            'regency' => 'Kota Yogyakarta',
            'full_address' => 'Jl. Malioboro No. 1',
            'participants' => [
                ['name' => 'Budi Santoso', 'jobs' => 'Karyawan Swasta', 'age' => 28],
                ['name' => 'Siti Aminah', 'jobs' => 'Guru/Dosen', 'age' => 26],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('attendees', 2);

        $attendees = Attendee::orderBy('id')->get();
        $this->assertNotEquals($attendees[0]->token, $attendees[1]->token);

        // Daftar 2 orang lagi dengan nomor HP yang sama harus ditolak (2 + 2 > 3)
        $this->post(route('event.register.submit'), [
            'registration_mode' => 'group',
            'phone_number' => '081234567890',
            'ticket_pin' => 'rahasia123',
            'regency' => 'Kota Yogyakarta',
            'full_address' => 'Jl. Malioboro No. 1',
            'participants' => [
                ['name' => 'Orang Tiga', 'jobs' => 'Pelajar/Mahasiswa', 'age' => 20],
                ['name' => 'Orang Empat', 'jobs' => 'Pelajar/Mahasiswa', 'age' => 19],
            ],
        ])->assertSessionHasErrors('phone_number');

        // Cari via Token tanpa PIN tidak boleh menampilkan tiket
        $this->get(route('ticket.find', ['token_query' => $attendees[0]->token]))
            ->assertStatus(200)
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Unduh PDF')
            ->assertSee('PIN / Password wajib diisi');

        // Cari via Token dengan PIN salah tidak boleh menampilkan tiket
        $this->get(route('ticket.find', ['token_query' => $attendees[0]->token, 'pin_query' => 'salah999']))
            ->assertStatus(200)
            ->assertDontSee('Budi Santoso')
            ->assertSee('tidak cocok');

        // Cari via Token dengan PIN benar menampilkan tiket
        $this->get(route('ticket.find', ['token_query' => $attendees[0]->token, 'pin_query' => 'rahasia123']))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertSee('Unduh PDF');

        // Cari via No. HP tanpa PIN tidak boleh menampilkan tiket
        $this->get(route('ticket.find', ['hp_query' => '081234567890']))
            ->assertStatus(200)
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Unduh PDF')
            ->assertSee('PIN / Password wajib diisi');

        // Cari via No. HP dengan PIN salah tidak boleh menampilkan tiket
        $this->get(route('ticket.find', ['hp_query' => '081234567890', 'pin_query' => 'salah999']))
            ->assertStatus(200)
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Unduh PDF')
            ->assertSee('tidak cocok');

        // Cari via No. HP dengan PIN benar menampilkan kedua tiket satu per satu
        $this->get(route('ticket.find', ['hp_query' => '081234567890', 'pin_query' => 'rahasia123']))
            ->assertStatus(200)
            ->assertSee($attendees[0]->token)
            ->assertSee($attendees[1]->token)
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah');

        // Cari via Nama dengan PIN benar menampilkan tiket yang cocok
        $this->get(route('ticket.find', ['nama_query' => 'Siti Aminah', 'pin_query' => 'rahasia123']))
            ->assertStatus(200)
            ->assertSee($attendees[1]->token)
            ->assertDontSee('Budi Santoso');

        // Cek Undian wajib PIN: tanpa PIN ditolak, PIN salah ditolak, PIN benar menampilkan status
        $this->get(route('lottery.check', ['token' => $attendees[0]->token]))
            ->assertStatus(200)
            ->assertSee('PIN / Password pendaftaran wajib diisi');

        $this->get(route('lottery.check', ['token' => $attendees[0]->token, 'pin' => 'salah999']))
            ->assertStatus(200)
            ->assertSee('tidak cocok');

        $this->get(route('lottery.check', ['token' => $attendees[0]->token, 'pin' => 'rahasia123']))
            ->assertStatus(200)
            ->assertSee('Mohon Maaf, Belum Beruntung');

        // Download PDF tiket harus sukses (200, application/pdf) dan tepat 1 halaman
        $pdfResponse = $this->get(route('ticket.download', $attendees[0]->token));
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertMatchesRegularExpression('/\/Type\s*\/Pages[\s\S]*?\/Count\s+1\b/', $pdfResponse->getContent());
    }

    public function test_admin_and_tenant_dashboards_render_successfully(): void
    {
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $tenantRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'tenant', 'guard_name' => 'web']);

        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($adminRole);

        $tenantUser = User::factory()->create(['role' => 'tenant']);
        $tenantUser->assignRole($tenantRole);
        Tenant::create([
            'user_id' => $tenantUser->id,
            'tenant_name' => 'Booth Test',
            'category' => 'makanan',
            'phone_number' => '081234567890',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200);

        $this->actingAs($tenantUser)
            ->get(route('tenant.dashboard'))
            ->assertStatus(200);
    }

    public function test_admin_can_upload_news_cover_image(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($adminRole);

        $file = \Illuminate\Http\UploadedFile::fake()->image('liputan.jpg', 800, 450);

        $this->actingAs($admin)
            ->post(route('admin.newslatter.store'), [
                'title' => 'Liputan Pembukaan MJE #4',
                'description' => 'Ribuan pengunjung menghadiri pembukaan MJE #4.',
                'image' => $file,
            ])
            ->assertRedirect(route('admin.newslatter.index'));

        $news = \App\Models\News::latest()->first();
        $this->assertNotNull($news);
        $this->assertStringStartsWith('/storage/news_images/', (string) $news->image_url);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists(
            \Illuminate\Support\Str::after($news->image_url, '/storage/')
        );
    }
}
