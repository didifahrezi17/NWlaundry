<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ServicePublicSyncTest extends TestCase
{
    use DatabaseTransactions;

    public function test_homepage_and_catalog_reflect_admin_create_edit_deactivate_and_delete(): void
    {
        $admin = Admin::where('role', 'super_admin')->first() ?? Admin::first();
        $category = ServiceCategory::where('slug', 'premium-satuan')->first() ?? ServiceCategory::first();

        $this->assertNotNull($admin);
        $this->assertNotNull($category);

        // 1. Initial state reflects all 11 seeded services & categories from DB
        $initialHome = $this->get('/');
        $initialHome->assertStatus(200);
        $initialHome->assertSee('Daily Kiloan');
        $initialHome->assertSee('Premium Satuan');
        $initialHome->assertSee('Home &amp; Bedding', false);
        $initialHome->assertSee('Cuci Kering Lipat');
        $initialHome->assertSee('Cuci Kering Gosok');
        $initialHome->assertSee('Setrika Kiloan');
        $initialHome->assertSee('Kemeja \/ Kaos', false);
        $initialHome->assertSee('Bed Cover Sedang');
        $initialHome->assertSee('Gorden &amp; Karpet', false);

        // 2. Admin creates a new service -> immediately visible on / and /layanan
        $createResponse = $this->actingAs($admin, 'admin')->post('/admin/services', [
            'service_category_id' => $category->id,
            'name' => 'Cuci Sepatu Uji',
            'unit' => 'pasang',
            'description' => 'Perawatan khusus sepatu kanvas dan kulit.',
            'is_active' => '1',
            'prices' => [
                'reguler' => ['price' => 35000, 'duration' => '3 Hari'],
                'one_day' => ['price' => 45000, 'duration' => '24 Jam'],
                'express' => ['price' => 60000, 'duration' => '6 Jam'],
                'kilat' => ['price' => 75000, 'duration' => '3 Jam'],
            ],
        ]);
        $createResponse->assertRedirect('/admin/services');

        $created = Service::where('name', 'Cuci Sepatu Uji')->first();
        $this->assertNotNull($created);

        $homeAfterCreate = $this->get('/');
        $homeAfterCreate->assertStatus(200);
        $homeAfterCreate->assertSee('Cuci Sepatu Uji');
        $homeAfterCreate->assertViewHas('pricingCategories', function ($cats) {
            $satuan = $cats->firstWhere('slug', 'premium-satuan');
            $items = collect($satuan['prices']['reguler'] ?? []);
            return $items->contains(fn ($i) => $i['name'] === 'Cuci Sepatu Uji' && $i['price'] === 'Rp35.000/pasang');
        });

        $catalogAfterCreate = $this->get('/layanan');
        $catalogAfterCreate->assertStatus(200);
        $catalogAfterCreate->assertSee('Cuci Sepatu Uji');
        $catalogAfterCreate->assertSee('35.000');

        // 3. Admin edits service name & price -> immediately updated on / and /layanan
        $updateResponse = $this->actingAs($admin, 'admin')->put('/admin/services/' . $created->id, [
            'service_category_id' => $category->id,
            'name' => 'Deep Clean Sepatu Baru',
            'unit' => 'pasang',
            'description' => 'Deep cleaning sepatu menyeluruh.',
            'is_active' => '1',
            'prices' => [
                'reguler' => ['price' => 42000, 'duration' => '3 Hari'],
                'one_day' => ['price' => 52000, 'duration' => '24 Jam'],
                'express' => ['price' => 68000, 'duration' => '6 Jam'],
                'kilat' => ['price' => 85000, 'duration' => '3 Jam'],
            ],
        ]);
        $updateResponse->assertRedirect('/admin/services');

        $homeAfterEdit = $this->get('/');
        $homeAfterEdit->assertStatus(200);
        $homeAfterEdit->assertDontSee('Cuci Sepatu Uji');
        $homeAfterEdit->assertSee('Deep Clean Sepatu Baru');
        $homeAfterEdit->assertViewHas('pricingCategories', function ($cats) {
            $satuan = $cats->firstWhere('slug', 'premium-satuan');
            $items = collect($satuan['prices']['reguler'] ?? []);
            return $items->contains(fn ($i) => $i['name'] === 'Deep Clean Sepatu Baru' && $i['price'] === 'Rp42.000/pasang');
        });

        $catalogAfterEdit = $this->get('/layanan');
        $catalogAfterEdit->assertStatus(200);
        $catalogAfterEdit->assertDontSee('Cuci Sepatu Uji');
        $catalogAfterEdit->assertSee('Deep Clean Sepatu Baru');

        // 4. Admin deactivates service -> hidden on / and /layanan
        $deactivateResponse = $this->actingAs($admin, 'admin')->put('/admin/services/' . $created->id, [
            'service_category_id' => $category->id,
            'name' => 'Deep Clean Sepatu Baru',
            'unit' => 'pasang',
            'description' => 'Deep cleaning sepatu menyeluruh.',
            'prices' => [
                'reguler' => ['price' => 42000, 'duration' => '3 Hari'],
                'one_day' => ['price' => 52000, 'duration' => '24 Jam'],
                'express' => ['price' => 68000, 'duration' => '6 Jam'],
                'kilat' => ['price' => 85000, 'duration' => '3 Jam'],
            ],
        ]);
        $deactivateResponse->assertRedirect('/admin/services');

        $this->get('/')->assertStatus(200)->assertDontSee('Deep Clean Sepatu Baru');
        $this->get('/layanan')->assertStatus(200)->assertDontSee('Deep Clean Sepatu Baru');

        // 5. Admin deletes service -> removed completely from DB and customer pages
        $deleteResponse = $this->actingAs($admin, 'admin')->delete('/admin/services/' . $created->id);
        $deleteResponse->assertRedirect('/admin/services');
        $this->assertNull(Service::find($created->id));
        $this->get('/')->assertStatus(200)->assertDontSee('Deep Clean Sepatu Baru');
    }

    public function test_homepage_shows_empty_states_when_all_services_deleted(): void
    {
        $admin = Admin::where('role', 'super_admin')->first() ?? Admin::first();

        foreach (Service::all() as $service) {
            $this->actingAs($admin, 'admin')->delete('/admin/services/' . $service->id);
        }

        $this->assertEquals(0, Service::count());

        $homeWhenEmpty = $this->get('/');
        $homeWhenEmpty->assertStatus(200);
        $homeWhenEmpty->assertSee('Belum Ada Layanan Aktif');
        $homeWhenEmpty->assertSee('Belum Ada Daftar Tarif Layanan');
        $homeWhenEmpty->assertDontSee('Cuci Kering Lipat');
        $homeWhenEmpty->assertDontSee('Cuci Kering Gosok');
        $homeWhenEmpty->assertDontSee('Setrika Kiloan');
    }
}
