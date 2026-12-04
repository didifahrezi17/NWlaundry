<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BusinessProfile;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Promo;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NWlaundrySystemTest extends TestCase
{
    public function test_public_homepage_renders_successfully()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('NW Express Laundry');
        $response->assertSee('BERSIH, RAPI, WANGI & CEPAT');
        $response->assertSee('Kami Jemput, Kami Antar');
        $response->assertSee('PROMO NW EXPRESS LAUNDRY');
        $response->assertSee('0852-7413-2311');
        $response->assertSee('KUMPULKAN POIN DAN IKUTI UNDIAN');
        $response->assertSee('Yuk, Serahkan Urusan Laundry Anda kepada NW Express Laundry!');
        $response->assertSee('Pakaian Bersih, Rapi, Wangi, dan Tidak Perlu Repot');
        $response->assertSee('Dari kaos harian sampai karpet');
        $response->assertSee('Pilih kategori, lalu kecepatan');
        $response->assertSee('Cari Outlet Terdekat');
        $response->assertSee('Lihat Promo');
    }

    public function test_public_services_page_renders_successfully()
    {
        $response = $this->get('/layanan');
        $response->assertStatus(200);
        $response->assertSee('Katalog');
        $response->assertSee('Daily Kiloan');
        $response->assertSee('Premium Satuan');
    }

    public function test_public_outlets_page_renders_successfully()
    {
        $response = $this->get('/outlet');
        $response->assertStatus(200);
        $response->assertSee('6 Cabang Outlet');
        $response->assertSee('nwDedicatedOutletsMap');
        $response->assertSee('0852-7413-2311');
    }

    public function test_customer_can_place_order_successfully()
    {
        $outlet = Outlet::first();
        $service = Service::first();

        $orderData = [
            'outlet_id' => $outlet->id,
            'customer_name' => 'Fahri Test User',
            'customer_whatsapp' => '081234567899',
            'pickup_address' => 'Jl. Pengujian No. 100, Pekanbaru',
            'pickup_date' => date('Y-m-d'),
            'pickup_time' => '10:00 - 12:00 WIB',
            'speed_type' => 'reguler',
            'completion_action' => 'Langsung Kirim',
            'notes' => 'Test order otomatis',
            'items' => [
                [
                    'service_id' => $service->id,
                    'quantity' => 4.5,
                ],
            ],
        ];

        $response = $this->post('/pesanan', $orderData);
        $response->assertSessionHasNoErrors();
        
        $order = Order::where('customer_name', 'Fahri Test User')->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertStringStartsWith('ORD-', $order->order_code);
        $this->assertEquals('Menunggu Konfirmasi', $order->status);
        $this->assertCount(1, $order->items);

        $response->assertRedirect(route('orders.success', $order->order_code));

        $successPage = $this->get(route('orders.success', $order->order_code));
        $successPage->assertStatus(200);
        $successPage->assertSee($order->order_code);
        $successPage->assertSee('Fahri Test User');
    }

    public function test_admin_cannot_access_dashboard_without_login()
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_demo_credentials()
    {
        $response = $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated('admin');
    }

    public function test_authenticated_admin_can_view_dashboard_and_orders()
    {
        $admin = Admin::where('username', 'admin')->first();
        $this->assertNotNull($admin);

        $dashboardResponse = $this->actingAs($admin, 'admin')->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Ringkasan Dashboard');
        $dashboardResponse->assertSee('Total Pesanan');

        $ordersResponse = $this->actingAs($admin, 'admin')->get('/admin/pesanan');
        $ordersResponse->assertStatus(200);
        $ordersResponse->assertSee('Manajemen Pesanan');

        $order = Order::first();
        if ($order) {
            $showResponse = $this->actingAs($admin, 'admin')->get('/admin/pesanan/' . $order->id);
            $showResponse->assertStatus(200);
            $showResponse->assertSee($order->order_code);
            $showResponse->assertSee('Hubungi Pelanggan via WhatsApp');

            $invoiceResponse = $this->actingAs($admin, 'admin')->get('/admin/pesanan/' . $order->id . '/invoice');
            $invoiceResponse->assertStatus(200);
            $invoiceResponse->assertSee('INVOICE PESANAN');

            // Test updating order status
            $statusResponse = $this->actingAs($admin, 'admin')->patch('/admin/pesanan/' . $order->id . '/status', [
                'status' => 'Diproses',
            ]);
            $statusResponse->assertSessionHas('success');
            $this->assertEquals('Diproses', $order->fresh()->status);
        }
    }

    public function test_admin_outlet_crud_operations()
    {
        $admin = Admin::where('username', 'admin')->first();

        // 1. Index
        $indexResponse = $this->actingAs($admin, 'admin')->get('/admin/outlets');
        $indexResponse->assertStatus(200);

        // 2. Create
        $createResponse = $this->actingAs($admin, 'admin')->get('/admin/outlets/create');
        $createResponse->assertStatus(200);

        // 3. Store
        $storeResponse = $this->actingAs($admin, 'admin')->post('/admin/outlets', [
            'name' => 'Outlet Cabang Baru Testing',
            'address' => 'Jl. Testing Baru No. 12, Pekanbaru',
            'opening_hours' => '08.00–21.00 WIB',
            'whatsapp' => '081299998888',
            'latitude' => 0.5070000,
            'longitude' => 101.4470000,
            'is_active' => '1',
        ]);
        $storeResponse->assertRedirect('/admin/outlets');

        $createdOutlet = Outlet::where('name', 'Outlet Cabang Baru Testing')->first();
        $this->assertNotNull($createdOutlet);

        // 4. Edit
        $editResponse = $this->actingAs($admin, 'admin')->get('/admin/outlets/' . $createdOutlet->id . '/edit');
        $editResponse->assertStatus(200);

        // 5. Update
        $updateResponse = $this->actingAs($admin, 'admin')->put('/admin/outlets/' . $createdOutlet->id, [
            'name' => 'Outlet Cabang Baru Updated',
            'address' => 'Jl. Testing Baru No. 12 Updated, Pekanbaru',
            'opening_hours' => '08.00–21.00 WIB',
            'whatsapp' => '081299998889',
            'latitude' => 0.5080000,
            'longitude' => 101.4480000,
            'is_active' => '1',
        ]);
        $updateResponse->assertRedirect('/admin/outlets');
        $this->assertEquals('Outlet Cabang Baru Updated', $createdOutlet->fresh()->name);

        // 6. Delete
        $deleteResponse = $this->actingAs($admin, 'admin')->delete('/admin/outlets/' . $createdOutlet->id);
        $deleteResponse->assertRedirect('/admin/outlets');
        $this->assertNull(Outlet::find($createdOutlet->id));
    }

    public function test_admin_services_crud_operations()
    {
        $admin = Admin::where('username', 'admin')->first();
        $category = ServiceCategory::first();

        // 1. Index
        $indexResponse = $this->actingAs($admin, 'admin')->get('/admin/services');
        $indexResponse->assertStatus(200);

        // 2. Create
        $createResponse = $this->actingAs($admin, 'admin')->get('/admin/services/create');
        $createResponse->assertStatus(200);

        // 3. Store
        $storeResponse = $this->actingAs($admin, 'admin')->post('/admin/services', [
            'service_category_id' => $category->id,
            'name' => 'Layanan Helm Premium Testing',
            'unit' => 'pcs',
            'description' => 'Deep cleaning dan sanitasi helm full face',
            'is_active' => '1',
            'prices' => [
                'reguler' => ['price' => 25000, 'duration' => '2 Hari'],
                'one_day' => ['price' => 35000, 'duration' => '24 Jam'],
                'express' => ['price' => 45000, 'duration' => '8 Jam'],
                'kilat' => ['price' => 60000, 'duration' => '4 Jam'],
            ],
        ]);
        $storeResponse->assertRedirect('/admin/services');

        $createdService = Service::where('name', 'Layanan Helm Premium Testing')->first();
        $this->assertNotNull($createdService);
        $this->assertCount(4, $createdService->prices);

        // 4. Update
        $updateResponse = $this->actingAs($admin, 'admin')->put('/admin/services/' . $createdService->id, [
            'service_category_id' => $category->id,
            'name' => 'Layanan Helm Premium Updated',
            'unit' => 'pcs',
            'description' => 'Deep cleaning dan sanitasi helm full face updated',
            'is_active' => '1',
            'prices' => [
                'reguler' => ['price' => 30000, 'duration' => '2 Hari'],
                'one_day' => ['price' => 40000, 'duration' => '24 Jam'],
                'express' => ['price' => 50000, 'duration' => '8 Jam'],
                'kilat' => ['price' => 70000, 'duration' => '4 Jam'],
            ],
        ]);
        $updateResponse->assertRedirect('/admin/services');
        $this->assertEquals('Layanan Helm Premium Updated', $createdService->fresh()->name);

        // 5. Delete
        $deleteResponse = $this->actingAs($admin, 'admin')->delete('/admin/services/' . $createdService->id);
        $deleteResponse->assertRedirect('/admin/services');
        $this->assertNull(Service::find($createdService->id));
    }

    public function test_admin_promos_crud_operations()
    {
        $admin = Admin::where('username', 'admin')->first();

        // 1. Index
        $indexResponse = $this->actingAs($admin, 'admin')->get('/admin/promos');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Manajemen Promo');

        // 2. Create
        $createResponse = $this->actingAs($admin, 'admin')->get('/admin/promos/create');
        $createResponse->assertStatus(200);

        // 3. Store
        $storeResponse = $this->actingAs($admin, 'admin')->post('/admin/promos', [
            'title' => 'Promo Sepatu Bersih',
            'badge' => 'Promo Spesial',
            'description' => 'Cuci 2 pasang sepatu gratis 1 pasang',
            'terms' => 'Berlaku setiap hari Jumat',
            'is_active' => '1',
            'sort_order' => 99,
        ]);
        $storeResponse->assertRedirect('/admin/promos');

        $createdPromo = Promo::where('title', 'Promo Sepatu Bersih')->first();
        $this->assertNotNull($createdPromo);

        // 4. Update
        $updateResponse = $this->actingAs($admin, 'admin')->put('/admin/promos/' . $createdPromo->id, [
            'title' => 'Promo Sepatu Bersih Updated',
            'badge' => 'Promo Hot',
            'description' => 'Cuci 2 pasang sepatu gratis 1 pasang updated',
            'terms' => 'Berlaku untuk semua pelanggan',
            'is_active' => '1',
            'sort_order' => 10,
        ]);
        $updateResponse->assertRedirect('/admin/promos');
        $this->assertEquals('Promo Sepatu Bersih Updated', $createdPromo->fresh()->title);

        // 5. Delete
        $deleteResponse = $this->actingAs($admin, 'admin')->delete('/admin/promos/' . $createdPromo->id);
        $deleteResponse->assertRedirect('/admin/promos');
        $this->assertNull(Promo::find($createdPromo->id));
    }

    public function test_admin_profile_and_account_update()
    {
        $admin = Admin::where('username', 'admin')->first();

        // 1. Profile edit view
        $profileEditResponse = $this->actingAs($admin, 'admin')->get('/admin/profil');
        $profileEditResponse->assertStatus(200);

        // 2. Profile update
        $profileUpdateResponse = $this->actingAs($admin, 'admin')->put('/admin/profil', [
            'brand_name' => 'NW Express Laundry',
            'hero_title' => 'BERSIH, RAPI, WANGI & CEPAT, KAMI SOLUSINYA!',
            'hero_subtitle' => 'NW Express Laundry merupakan usaha jasa laundry yang menyediakan layanan pencucian pakaian dan berbagai kebutuhan laundry dengan mengutamakan kebersihan, kerapian, keharuman, serta pelayanan yang praktis.',
            'promotion_text' => 'Gratis Antar Jemput (Radius 4 km)',
            'main_whatsapp' => '085274132311',
            'pickup_radius' => '4 km',
            'business_address' => 'Pekanbaru, Riau',
            'operating_hours' => 'Setiap hari: 08.00–21.00 WIB',
        ]);
        $profileUpdateResponse->assertRedirect('/admin/profil');

        // 3. Account edit view
        $accountEditResponse = $this->actingAs($admin, 'admin')->get('/admin/akun');
        $accountEditResponse->assertStatus(200);

        // 4. Account update name
        $accountUpdateResponse = $this->actingAs($admin, 'admin')->put('/admin/akun', [
            'name' => 'Administrator NW Express Updated',
            'username' => 'admin',
        ]);
        $accountUpdateResponse->assertRedirect('/admin/akun');
        $this->assertEquals('Administrator NW Express Updated', $admin->fresh()->name);
    }
}
