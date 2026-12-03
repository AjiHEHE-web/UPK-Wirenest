<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('does not open a separate scanner page', function () {
    $this->get('/ar/scan')->assertNotFound();
});

it('places free AR models at a hit-tested position that does not follow the camera', function () {
    $viewerScript = file_get_contents(resource_path('js/ar-viewer.js'));

    expect($viewerScript)
        ->toContain('model.scale.setScalar(0.6 / longestSide)')
        ->toContain("requiredFeatures: ['hit-test']")
        ->toContain('frame.getHitTestResults(hitTestSource)')
        ->toContain('modelContainer.position.setFromMatrixPosition(reticle.matrix)')
        ->toContain('modelContainer.quaternion.setFromRotationMatrix(reticle.matrix)')
        ->not->toContain('modelContainer.position.set(0, -0.75, -1.5)');
});

it('opens an AR model from its QR without signing in', function () {
    $modelId = '20ba8310-adee-4e4b-ad23-1a1fdb1ba1cd';

    DB::table('model_ar')->insert([
        'id_model_ar' => $modelId,
        'id_produk' => null,
        'nama_model' => 'Model Buket',
        'image_ar' => 'models/buket.glb',
        'created_at' => now(),
    ]);

    config(['filesystems.disks.public.url' => 'http://localhost:8000/storage']);

    $this->get(route('ar.show', $modelId))
        ->assertOk()
        ->assertSee('Model Buket')
        ->assertSee('data-model-url="/storage/models/buket.glb"', false)
        ->assertDontSee('http://localhost:8000/storage/models/buket.glb')
        ->assertSee('data-ar-viewer', false)
        ->assertSee('AR bebas')
        ->assertSee('ketuk untuk meletakkan model')
        ->assertDontSee('Lihat pada marker')
        ->assertDontSee('data-ar-marker-experience', false)
        ->assertDontSee('aframe-ar.js');
});

it('renders the authenticated storefront navigation without undefined Alpine state on AR pages', function () {
    $customer = User::factory()->create();
    $modelId = '20ba8310-adee-4e4b-ad23-1a1fdb1ba1cd';

    DB::table('model_ar')->insert([
        'id_model_ar' => $modelId,
        'id_produk' => null,
        'nama_model' => 'Model Buket',
        'image_ar' => 'models/buket.glb',
        'created_at' => now(),
    ]);

    $this->actingAs($customer)
        ->get(route('ar.show', $modelId))
        ->assertOk()
        ->assertSee('x-data="{ menuOpen: false, scrolled: window.scrollY > 24 }"', false)
        ->assertSee('scrolled = window.scrollY > 24', false);
});

it('offers the public AR scanner from order history', function () {
    $customer = User::factory()->create();
    Order::factory()->create(['id_user' => $customer->id_user]);

    $this->actingAs($customer)
        ->get(route('user.orders.index'))
        ->assertOk()
        ->assertSee('data-ar-open-scanner', false)
        ->assertSee('id="ar-scanner-dialog"', false)
        ->assertDontSee('href="/ar/scan"', false)
        ->assertSee('Scan QR AR');
});
