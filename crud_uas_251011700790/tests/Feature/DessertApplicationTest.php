<?php

namespace Tests\Feature;

use App\Models\Dessert;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DessertApplicationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_public_catalog_and_detail_are_accessible_without_login(): void
    {
        $dessert = Dessert::create([
            'id_dessert' => 'DS001',
            'gambar' => 'desserts/tiramisu.jpg',
            'nama_dessert' => 'Tiramisu Klasik Italia',
            'komposisi' => 'Mascarpone, espresso, kakao',
            'harga' => 45000,
            'kategori' => 'Cake',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tiramisu Klasik Italia')
            ->assertSee('DS001');

        $this->get('/?kategori=Cake')
            ->assertOk()
            ->assertSee('Tiramisu Klasik Italia');

        $this->get('/?q=Mascarpone')
            ->assertOk()
            ->assertSee('Tiramisu Klasik Italia');

        $this->get('/menu/' . $dessert->id)
            ->assertOk()
            ->assertSee('Tiramisu Klasik Italia')
            ->assertSee('Rp 45.000');
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin/desserts')->assertRedirect('/login');
        $this->get('/admin/desserts/create')->assertRedirect('/login');
        $this->get('/admin/laporan/pdf')->assertRedirect('/login');
    }

    public function test_login_with_valid_and_invalid_credentials_and_logout(): void
    {
        $this->get('/login')->assertOk();

        $this->from('/login')
            ->post('/login', [
                'username' => 'admin',
                'password' => 'salah123',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/admin/desserts');

        $this->assertAuthenticatedAs($this->admin);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_validation_rejects_empty_form_and_duplicate_id_dessert(): void
    {
        Storage::fake('public');

        Dessert::create([
            'id_dessert' => 'DS001',
            'gambar' => 'desserts/existing.jpg',
            'nama_dessert' => 'Menu Lama',
            'komposisi' => 'Gula, susu',
            'harga' => 20000,
            'kategori' => 'Pudding',
        ]);

        $this->actingAs($this->admin)
            ->post('/admin/desserts', [])
            ->assertSessionHasErrors([
                'id_dessert',
                'gambar',
                'nama_dessert',
                'komposisi',
                'harga',
                'kategori',
            ]);

        $this->actingAs($this->admin)
            ->post('/admin/desserts', [
                'id_dessert' => 'ds001',
                'gambar' => UploadedFile::fake()->image('dup.jpg', 400, 300),
                'nama_dessert' => 'Menu Duplikat',
                'komposisi' => 'Susu, coklat',
                'harga' => 25000,
                'kategori' => 'Cake',
            ])
            ->assertSessionHasErrors('id_dessert');
    }

    public function test_full_crud_lifecycle_including_image_replacement_and_deletion(): void
    {
        Storage::fake('public');

        // Create
        $firstImage = UploadedFile::fake()->image('choco-lava.jpg', 600, 450);

        $this->actingAs($this->admin)
            ->post('/admin/desserts', [
                'id_dessert' => 'ds010',
                'gambar' => $firstImage,
                'nama_dessert' => 'Choco Lava Cake',
                'komposisi' => 'Cokelat hitam, mentega, telur, tepung terigu',
                'harga' => 42000,
                'kategori' => 'Cake',
            ])
            ->assertRedirect('/admin/desserts')
            ->assertSessionHas('success');

        $dessert = Dessert::where('id_dessert', 'DS010')->firstOrFail();
        $oldImagePath = $dessert->gambar;
        Storage::disk('public')->assertExists($oldImagePath);

        // Read (index & show)
        $this->actingAs($this->admin)
            ->get('/admin/desserts')
            ->assertOk()
            ->assertSee('Choco Lava Cake')
            ->assertSee('DS010');

        $this->actingAs($this->admin)
            ->get('/admin/desserts/' . $dessert->id)
            ->assertOk()
            ->assertSee('Choco Lava Cake');

        // Update without changing image
        $this->actingAs($this->admin)
            ->put('/admin/desserts/' . $dessert->id, [
                'id_dessert' => 'DS010',
                'nama_dessert' => 'Choco Lava Premium',
                'komposisi' => 'Cokelat Belgia, mentega, telur, tepung terigu',
                'harga' => 49000,
                'kategori' => 'Cake',
            ])
            ->assertRedirect('/admin/desserts')
            ->assertSessionHas('success');

        $dessert->refresh();
        $this->assertSame('Choco Lava Premium', $dessert->nama_dessert);
        $this->assertSame($oldImagePath, $dessert->gambar);
        Storage::disk('public')->assertExists($oldImagePath);

        // Update with new image -> old image should be deleted
        $newImage = UploadedFile::fake()->image('choco-lava-new.png', 600, 450);

        $this->actingAs($this->admin)
            ->put('/admin/desserts/' . $dessert->id, [
                'id_dessert' => 'DS010',
                'gambar' => $newImage,
                'nama_dessert' => 'Choco Lava Deluxe',
                'komposisi' => 'Cokelat Belgia, mentega, telur, tepung terigu',
                'harga' => 52000,
                'kategori' => 'Cake',
            ])
            ->assertRedirect('/admin/desserts');

        $dessert->refresh();
        $this->assertNotSame($oldImagePath, $dessert->gambar);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($dessert->gambar);

        $latestImagePath = $dessert->gambar;

        // Delete -> record & image removed
        $this->actingAs($this->admin)
            ->delete('/admin/desserts/' . $dessert->id)
            ->assertRedirect('/admin/desserts')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('desserts', ['id' => $dessert->id]);
        Storage::disk('public')->assertMissing($latestImagePath);
    }

    public function test_export_pdf_generates_valid_pdf_response(): void
    {
        Dessert::create([
            'id_dessert' => 'DS001',
            'gambar' => 'desserts/tiramisu.jpg',
            'nama_dessert' => 'Tiramisu Klasik Italia',
            'komposisi' => 'Mascarpone, espresso, kakao',
            'harga' => 45000,
            'kategori' => 'Cake',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/laporan/pdf');

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}
