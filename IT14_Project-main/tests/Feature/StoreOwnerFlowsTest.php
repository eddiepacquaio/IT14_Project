<?php

use App\Http\Controllers\ReceiptScannerController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('store owners can register using the users table fields', function () {
    $response = $this->post(route('signup.store'), [
        'store_name' => 'Corner Shop',
        'owner_name' => 'A Store Owner',
        'phone_number' => '09123456780',
        'password' => 'strong-password',
        'password_confirmation' => 'strong-password',
    ]);

    $response->assertRedirect(route('login'));
    $user = DB::table('users')->where('phone_number', '09123456780')->first();

    expect($user)->not->toBeNull()
        ->and($user->store_name)->toBe('Corner Shop')
        ->and($user->theme_preference)->toBe('light')
        ->and(Hash::check('strong-password', $user->pin_code))->toBeTrue();

    expect(DB::table('categories')->where('user_id', $user->id)->count())->toBe(11);
});

test('store owners can log in and reach protected pages', function () {
    $user = User::factory()->create([
        'phone_number' => '09123456781',
        'pin_code' => Hash::make('strong-password'),
    ]);

    $this->post(route('login.submit'), [
        'phone_number' => $user->phone_number,
        'password' => 'strong-password',
    ])->assertRedirect('/dashboard')
        ->assertSessionHas('user_id', $user->id);

    $this->get(route('inventory.index'))->assertOk();
});

test('core store pages render the shared standardized sidebar', function () {
    $user = User::factory()->create([
        'store_name' => 'Jade Store',
    ]);

    $pages = [
        route('dashboard') => 'Home',
        route('debtors.index') => 'Debtors',
        route('sell.index') => 'Sell',
        route('inventory.index') => 'Inventory',
        route('reports.index') => 'Reports',
    ];

    foreach ($pages as $url => $activeLabel) {
        $this->withSession(['user_id' => $user->id])
            ->get($url)
            ->assertOk()
            ->assertSee('tracktally-sidebar', false)
            ->assertSee('tracktallySidebarToggle', false)
            ->assertSee('tracktallySidebarOverlay', false)
            ->assertSee('Track&amp;Tally', false)
            ->assertSee('Store Owner')
            ->assertSee('Jade Store')
            ->assertSee('Log Out')
            ->assertSee('nav-link active', false);
    }
});

test('dashboard stock alerts link to automatically filtered inventory views', function () {
    $user = User::factory()->create();

    DB::table('products')->insert([
        [
            'user_id' => $user->id,
            'name' => 'Low Stock Soap',
            'category' => 'Personal Care',
            'unit' => 'piece',
            'unit_price' => 20,
            'item_price' => 20,
            'stock_quantity' => 3,
            'low_stock_threshold' => 5,
            'created_at' => now(),
        ],
        [
            'user_id' => $user->id,
            'name' => 'Out of Stock Rice',
            'category' => 'Grocery',
            'unit' => 'piece',
            'unit_price' => 50,
            'item_price' => 50,
            'stock_quantity' => 0,
            'low_stock_threshold' => 5,
            'created_at' => now(),
        ],
    ]);

    $this->withSession(['user_id' => $user->id])
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Low Stock Alert')
        ->assertSee('Out of Stock Alert')
        ->assertSee(route('inventory.index', ['filter' => 'low']), false)
        ->assertSee(route('inventory.index', ['filter' => 'out']), false);

    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.index', ['filter' => 'low']))
        ->assertOk()
        ->assertSee('Low Stock Soap')
        ->assertSee('const initialStockFilter = "low";', false);

    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.index', ['filter' => 'out']))
        ->assertOk()
        ->assertSee('Out of Stock Rice')
        ->assertSee('const initialStockFilter = "out";', false);
});

test('dashboard date follows the Philippines local calendar day', function () {
    $user = User::factory()->create();
    $this->travelTo(\Carbon\Carbon::parse('2026-12-10 16:30:00', 'UTC'));

    $this->withSession(['user_id' => $user->id])
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Friday, December 11, 2026');
});

test('store pages show the signed-in store name instead of demo placeholders', function () {
    $user = User::factory()->create([
        'owner_name' => 'Jade Owner',
        'store_name' => 'Jade Store',
    ]);

    foreach ([
        route('dashboard'),
        route('debtors.index'),
        route('sell.index'),
        route('inventory.index'),
        route('reports.index'),
    ] as $route) {
        $this->withSession([
            'user_id' => $user->id,
            'owner_name' => $user->owner_name,
            'store_name' => $user->store_name,
        ])->get($route)
            ->assertOk()
            ->assertSee('store-owner-profile__avatar')
            ->assertSee('Store Owner')
            ->assertSee('Jade Store')
            ->assertDontSee('Susan Store');
    }
});

test('profile offers only light and dark theme choices', function () {
    $user = User::factory()->create();

    $this->withSession(['user_id' => $user->id])
        ->get(route('profile.index'))
        ->assertOk()
        ->assertSee('Light Mode')
        ->assertSee('Dark Mode')
        ->assertDontSee('System Default')
        ->assertSee('value="light"', false)
        ->assertSee('data-theme-option', false)
        ->assertSee('tracktally-theme', false);
});

test('store owner theme preference is saved and restored at login', function () {
    $user = User::factory()->create([
        'phone_number' => '09123456783',
        'pin_code' => Hash::make('strong-password'),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->patchJson(route('profile.theme.update'), [
            'theme_preference' => 'dark',
        ])
        ->assertOk()
        ->assertJson(['theme_preference' => 'dark']);

    expect(DB::table('users')->where('id', $user->id)->value('theme_preference'))
        ->toBe('dark');

    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->post(route('login.submit'), [
        'phone_number' => $user->phone_number,
        'password' => 'strong-password',
    ])->assertRedirect('/dashboard')
        ->assertSessionHas('theme_preference', 'dark');
});

test('standalone single product creation routes are removed', function () {
    $user = User::factory()->create();

    $this->withSession(['user_id' => $user->id])
        ->get('/inventory/new')
        ->assertNotFound();
    $this->withSession(['user_id' => $user->id])
        ->post('/inventory')
        ->assertStatus(405);
    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.index'))
        ->assertOk()
        ->assertDontSee('New Product')
        ->assertSee('Bulk Add Products')
        ->assertSee('id="inventory-category"', false);
});

test('store owners can manage categories and cannot delete categories in use', function () {
    $user = User::factory()->create();

    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.categories.index'))
        ->assertOk()
        ->assertSee('Beverages')
        ->assertSee('Dairy Products')
        ->assertSee('Other');

    expect(DB::table('categories')->where('user_id', $user->id)->count())->toBe(11);

    $this->post(route('inventory.categories.store'), [
        'name' => 'Seasonal',
        'icon' => 'basket',
    ])->assertRedirect(route('inventory.categories.index'));

    $categoryId = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'seasonal')
        ->value('id');

    $this->get(route('inventory.categories.index', ['search' => 'seasonal']))
        ->assertOk()
        ->assertSee('Seasonal')
        ->assertDontSee('Beverages');

    $this->put(route('inventory.categories.update', $categoryId), [
        'name' => 'Seasonal Specials',
        'icon' => 'cookie',
    ])->assertRedirect(route('inventory.categories.index'));

    $this->assertDatabaseHas('categories', [
        'id' => $categoryId,
        'user_id' => $user->id,
        'name' => 'Seasonal Specials',
        'icon' => 'cookie',
    ]);

    $this->post(route('inventory.bulk.store'), [
        'products' => [[
            'name' => 'Holiday Cookies',
            'category_id' => $categoryId,
            'selling_price' => 12,
            'stock_quantity' => 5,
        ]],
    ])->assertRedirect(route('inventory.index'));

    $this->delete(route('inventory.categories.destroy', $categoryId))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('categories', ['id' => $categoryId]);
    $this->assertDatabaseHas('products', [
        'user_id' => $user->id,
        'name' => 'Holiday Cookies',
        'category_id' => $categoryId,
        'category' => 'Seasonal Specials',
    ]);

    $unusedCategoryId = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'snacks')
        ->value('id');

    $this->delete(route('inventory.categories.destroy', $unusedCategoryId))
        ->assertRedirect(route('inventory.categories.index'));

    $this->assertDatabaseMissing('categories', ['id' => $unusedCategoryId]);
    $this->get(route('inventory.categories.index'))
        ->assertOk()
        ->assertDontSee('Snacks');
    expect(DB::table('categories')->where('user_id', $user->id)->count())->toBe(11);
});

test('store owners can upload, replace, remove, and delete category photos', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.categories.index'))
        ->assertOk();

    $this->post(route('inventory.categories.store'), [
        'name' => 'Photo Category',
        'icon' => 'basket',
        'photo' => UploadedFile::fake()->create('category.jpg', 10, 'image/jpeg'),
    ])->assertRedirect(route('inventory.categories.index'));

    $category = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'photo category')
        ->first();

    expect($category->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($category->image_path);
    $this->get(route('inventory.categories.index'))
        ->assertOk()
        ->assertSee('storage/'.$category->image_path, false);
    $this->get(route('inventory.index'))
        ->assertOk()
        ->assertDontSee('storage/'.$category->image_path, false);

    $oldImagePath = $category->image_path;
    $this->put(route('inventory.categories.update', $category->id), [
        'name' => 'Photo Category',
        'icon' => 'basket',
        'photo' => UploadedFile::fake()->create('replacement.png', 10, 'image/png'),
    ])->assertRedirect(route('inventory.categories.index'));

    $newImagePath = DB::table('categories')->where('id', $category->id)->value('image_path');
    expect($newImagePath)->not->toBe($oldImagePath);
    Storage::disk('public')->assertMissing($oldImagePath);
    Storage::disk('public')->assertExists($newImagePath);

    $this->put(route('inventory.categories.update', $category->id), [
        'name' => 'Photo Category',
        'icon' => 'basket',
        'remove_image' => '1',
    ])->assertRedirect(route('inventory.categories.index'));

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'image_path' => null,
    ]);
    Storage::disk('public')->assertMissing($newImagePath);

    $this->post(route('inventory.categories.store'), [
        'name' => 'Disposable Photo',
        'icon' => 'basket',
        'photo' => UploadedFile::fake()->create('disposable.jpg', 10, 'image/jpeg'),
    ])->assertRedirect(route('inventory.categories.index'));
    $disposable = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'disposable photo')
        ->first();

    $this->delete(route('inventory.categories.destroy', $disposable->id))
        ->assertRedirect(route('inventory.categories.index'));
    Storage::disk('public')->assertMissing($disposable->image_path);
});

test('category names and product assignments are isolated by store', function () {
    $owner = User::factory()->create();
    $otherOwner = User::factory()->create();

    $this->withSession(['user_id' => $owner->id])
        ->get(route('inventory.categories.index'))
        ->assertOk();
    $this->withSession(['user_id' => $otherOwner->id])
        ->get(route('inventory.categories.index'))
        ->assertOk();

    $foreignCategoryId = DB::table('categories')
        ->where('user_id', $otherOwner->id)
        ->where('name_key', 'beverages')
        ->value('id');

    $this->withSession(['user_id' => $owner->id])
        ->post(route('inventory.categories.store'), [
            'name' => ' beverages ',
            'icon' => 'bottle',
            'color' => '#3b82f6',
        ])
        ->assertSessionHasErrors('name');

    $this->withSession(['user_id' => $owner->id])
        ->post(route('inventory.bulk.store'), [
            'products' => [[
                'name' => 'Private Product',
                'category_id' => $foreignCategoryId,
                'selling_price' => 10,
                'stock_quantity' => 1,
            ]],
        ])->assertSessionHasErrors('products.0.category_id');

    $this->assertDatabaseMissing('products', [
        'user_id' => $owner->id,
        'name' => 'Private Product',
    ]);

    $this->put(route('inventory.categories.update', $foreignCategoryId), [
        'name' => 'Changed by another store',
        'icon' => 'tag',
        'color' => '#64748b',
    ])->assertNotFound();
});

test('inventory can filter and sort products by store category', function () {
    $user = User::factory()->create();

    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.categories.index'))
        ->assertOk();

    $beveragesId = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'beverages')
        ->value('id');
    $snacksId = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'snacks')
        ->value('id');

    foreach ([
        ['name' => 'Tea', 'category_id' => $beveragesId, 'category' => 'Beverages', 'stock_quantity' => 4],
        ['name' => 'Chips', 'category_id' => $snacksId, 'category' => 'Snacks', 'stock_quantity' => 9],
        ['name' => 'Mystery Candy', 'category_id' => null, 'category' => 'Other', 'stock_quantity' => 2],
    ] as $product) {
        DB::table('products')->insert([
            'user_id' => $user->id,
            'name' => $product['name'],
            'category_id' => $product['category_id'],
            'category' => $product['category'],
            'unit' => 'piece',
            'unit_price' => 10,
            'item_price' => 10,
            'stock_quantity' => $product['stock_quantity'],
            'low_stock_threshold' => 1,
            'created_at' => now(),
        ]);
    }

    $this->get(route('inventory.index', ['category_id' => $beveragesId]))
        ->assertOk()
        ->assertSee('Tea')
        ->assertSee('data-product-select', false)
        ->assertSee('id="inventory-category"', false)
        ->assertSee('Beverages')
        ->assertDontSee('Browse Categories')
        ->assertDontSee('category-filter-card', false)
        ->assertDontSee('Chips');

    $teaId = DB::table('products')->where('user_id', $user->id)->where('name', 'Tea')->value('id');
    $this->get(route('inventory.index'))
        ->assertOk()
        ->assertViewHas('allProductsCount', 3)
        ->assertSee('Tea')
        ->assertSee('Chips')
        ->assertSee('Mystery Candy')
        ->assertSee('4 pieces')
        ->assertSee('9 pieces')
        ->assertSee('id="inventory-category"', false)
        ->assertDontSee('Browse Categories')
        ->assertDontSee('category-filter-card', false)
        ->assertSee('product-select-card', false)
        ->assertSee('id="editSelectedProduct"', false)
        ->assertSee('id="deleteSelectedProductForm"', false)
        ->assertSee('hidden', false)
        ->assertDontSee('<table class="inventory-table"', false)
        ->assertSee(route('inventory.edit', $teaId), false);

    $this->get(route('inventory.index', ['search' => 'Tea']))
        ->assertOk()
        ->assertSee('Tea')
        ->assertDontSee('Chips');

    $this->get(route('inventory.edit', $teaId))
        ->assertOk()
        ->assertSee('value="Tea"', false)
        ->assertSee('value="10"', false)
        ->assertSee('name="image"', false);

    $sortedResponse = $this->get(route('inventory.index', [
        'sort' => 'stock',
        'direction' => 'desc',
    ]))->assertOk();

    expect(strpos($sortedResponse->getContent(), 'Chips'))
        ->toBeLessThan(strpos($sortedResponse->getContent(), 'Tea'));
});

test('inventory opens directly to products without the all products card', function () {
    $user = User::factory()->create();
    DB::table('products')->insert([
        'user_id' => $user->id,
        'name' => 'Hidden Rice',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 5,
        'low_stock_threshold' => 1,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.index'))
        ->assertOk()
        ->assertViewHas('products', fn ($products) => $products->contains('name', 'Hidden Rice'))
        ->assertSee('Hidden Rice')
        ->assertSee('id="inventory-category"', false)
        ->assertSee('Manage Categories')
        ->assertSee('Bulk Add Products')
        ->assertDontSee('id="inventory-sort"', false)
        ->assertDontSee('id="inventory-direction"', false)
        ->assertDontSee('class="bulk-tool-link" href="'.route('inventory.bulk.create').'"', false)
        ->assertDontSee('Browse Categories')
        ->assertDontSee('inventory-start-button', false)
        ->assertDontSee('Back to Inventory');
});

test('store owners can replace or remove a product image while editing it', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.categories.index'))
        ->assertOk();

    $categoryId = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'beverages')
        ->value('id');
    $oldImagePath = 'products/old-product.png';
    Storage::disk('public')->put($oldImagePath, 'old image');
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Juice',
        'category_id' => $categoryId,
        'category' => 'Beverages',
        'unit' => 'piece',
        'unit_price' => 30,
        'item_price' => 30,
        'stock_quantity' => 5,
        'low_stock_threshold' => 2,
        'image_path' => $oldImagePath,
        'created_at' => now(),
    ]);

    $updateData = [
        'name' => 'Juice',
        'category_id' => $categoryId,
        'unit' => 'piece',
        'measurement_value' => null,
        'item_price' => 30,
        'unit_price' => 30,
        'stock_quantity' => 5,
        'low_stock_threshold' => 2,
    ];

    $this->withSession(['user_id' => $user->id])
        ->put(route('inventory.update', $productId), $updateData + [
            'image' => UploadedFile::fake()->create('new-product.png', 10, 'image/png'),
        ])
        ->assertRedirect(route('inventory.index'));

    $newImagePath = DB::table('products')->where('id', $productId)->value('image_path');
    expect($newImagePath)->not->toBe($oldImagePath);
    Storage::disk('public')->assertMissing($oldImagePath);
    Storage::disk('public')->assertExists($newImagePath);

    $this->withSession(['user_id' => $user->id])
        ->put(route('inventory.update', $productId), $updateData + ['remove_image' => 1])
        ->assertRedirect(route('inventory.index'));

    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'image_path' => null,
    ]);
    Storage::disk('public')->assertMissing($newImagePath);
});

test('editing a product stock quantity records an adjustment', function () {
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Rice',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 8,
        'low_stock_threshold' => 2,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->put(route('inventory.update', $productId), [
            'name' => 'Rice',
            'unit' => 'piece',
            'item_price' => 20,
            'unit_price' => 20,
            'stock_quantity' => 5,
            'low_stock_threshold' => 2,
        ])
        ->assertRedirect(route('inventory.index'));

    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $productId,
        'movement_type' => 'adjustment',
        'quantity' => 3,
        'stock_before' => 8,
        'stock_after' => 5,
    ]);
});

test('store owners can bulk add products and record opening stock', function () {
    $user = User::factory()->create();

    $this->withSession(['user_id' => $user->id])
        ->post(route('inventory.bulk.store'), [
            'products' => [
                [
                    'name' => 'Beans',
                    'category' => 'Grocery',
                    'selling_price' => 12.5,
                    'stock_quantity' => 9,
                ],
                [
                    'name' => 'Soap',
                    'category' => 'Household',
                    'selling_price' => 18,
                    'stock_quantity' => 4,
                ],
            ],
        ])
        ->assertRedirect(route('inventory.index'));

    $this->assertDatabaseCount('products', 2);
    $this->assertDatabaseCount('stock_movements', 2);
    $this->assertDatabaseHas('products', [
        'user_id' => $user->id,
        'name' => 'Beans',
        'stock_quantity' => 9,
        'item_price' => 12.5,
    ]);
});

test('bulk product creation assigns an existing category', function () {
    $user = User::factory()->create();

    $this->withSession(['user_id' => $user->id])
        ->get(route('inventory.bulk.create'))
        ->assertOk()
        ->assertSee('category_id');

    $categoryId = DB::table('categories')
        ->where('user_id', $user->id)
        ->where('name_key', 'beverages')
        ->value('id');

    $this->post(route('inventory.bulk.store'), [
        'products' => [[
            'name' => 'Orange Juice',
            'category_id' => $categoryId,
            'selling_price' => 28,
            'stock_quantity' => 6,
        ]],
    ])->assertRedirect(route('inventory.index'));

    $this->assertDatabaseHas('products', [
        'user_id' => $user->id,
        'name' => 'Orange Juice',
        'category_id' => $categoryId,
        'category' => 'Beverages',
    ]);
});

test('bulk add rejects duplicate names without partially inserting products', function () {
    $user = User::factory()->create();
    DB::table('products')->insert([
        'user_id' => $user->id,
        'name' => 'Rice',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 5,
        'low_stock_threshold' => 1,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->from(route('inventory.bulk.create'))
        ->post(route('inventory.bulk.store'), [
            'products' => [
                [
                    'name' => 'Beans',
                    'selling_price' => 10,
                    'stock_quantity' => 3,
                ],
                [
                    'name' => ' rice ',
                    'selling_price' => 20,
                    'stock_quantity' => 2,
                ],
            ],
        ])
        ->assertRedirect(route('inventory.bulk.create'))
        ->assertSessionHasErrors();

    $this->assertDatabaseCount('products', 1);
    $this->assertDatabaseCount('stock_movements', 0);
});

test('bulk restock shows a confirmation and records the confirmed stock movement', function () {
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Rice',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 5,
        'low_stock_threshold' => 1,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->post(route('inventory.bulk.restock.preview'), [
            'selected' => [$productId],
            'quantities' => [$productId => 7],
        ])
        ->assertOk()
        ->assertSee('5 pieces')
        ->assertSee('+7 pieces')
        ->assertSee('12 pieces')
        ->assertViewHas('entries', function ($entries) use ($productId) {
            return $entries[0]['product_id'] === $productId
                && $entries[0]['stock_before'] === 5
                && $entries[0]['quantity'] === 7
                && $entries[0]['stock_after'] === 12;
        });

    $this->post(route('inventory.bulk.restock.store'), [
        'selected' => [$productId],
        'quantities' => [$productId => 7],
        'stock_before' => [$productId => 5],
    ])->assertRedirect(route('inventory.index'));

    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'stock_quantity' => 12,
    ]);
    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $productId,
        'movement_type' => 'bulk_restock',
        'quantity' => 7,
        'stock_before' => 5,
        'stock_after' => 12,
    ]);
});

test('restock confirmation cannot apply a stale stock summary', function () {
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Rice',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 5,
        'low_stock_threshold' => 1,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->post(route('inventory.bulk.restock.store'), [
            'selected' => [$productId],
            'quantities' => [$productId => 7],
            'stock_before' => [$productId => 4],
        ])
        ->assertSessionHasErrors('selected');

    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'stock_quantity' => 5,
    ]);
    $this->assertDatabaseCount('stock_movements', 0);
});

test('store owners cannot restock another store products', function () {
    $owner = User::factory()->create();
    $otherOwner = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $otherOwner->id,
        'name' => 'Private stock',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 5,
        'low_stock_threshold' => 1,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $owner->id])
        ->post(route('inventory.bulk.restock.store'), [
            'selected' => [$productId],
            'quantities' => [$productId => 7],
            'stock_before' => [$productId => 5],
        ])
        ->assertSessionHasErrors('selected');

    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'stock_quantity' => 5,
    ]);
    $this->assertDatabaseCount('stock_movements', 0);
});

test('CSV import previews duplicate products and does not overwrite existing details', function () {
    $user = User::factory()->create();
    DB::table('products')->insert([
        'user_id' => $user->id,
        'name' => 'Rice',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 5,
        'low_stock_threshold' => 1,
        'created_at' => now(),
    ]);

    $response = $this->withSession(['user_id' => $user->id])
        ->post(route('inventory.import.preview'), [
            'file' => UploadedFile::fake()->createWithContent(
                'products.csv',
                "product_name,category,selling_price,initial_stock_quantity\nBeans,Grocery,12.50,9\nRice,Grocery,99,2\n"
            ),
        ])
        ->assertOk()
        ->assertViewHas('validCount', 1)
        ->assertViewHas('invalidCount', 1)
        ->assertSee('Possible duplicate');

    $token = $response->viewData('token');
    $this->post(route('inventory.import.save', $token))
        ->assertRedirect(route('inventory.import'))
        ->assertSessionHasErrors();

    $this->assertDatabaseCount('products', 1);
    $this->assertDatabaseHas('products', [
        'name' => 'Rice',
        'item_price' => 20,
        'stock_quantity' => 5,
    ]);
});

test('Excel import reads the first worksheet and creates reviewed products', function () {
    if (! class_exists(ZipArchive::class)) {
        $this->markTestSkipped('The ZIP extension is required for Excel import.');
    }

    $user = User::factory()->create();
    $path = tempnam(sys_get_temp_dir(), 'tracktally-products-');
    $zip = new ZipArchive;

    expect($zip->open($path, ZipArchive::OVERWRITE))->toBeTrue();
    $zip->addFromString(
        'xl/workbook.xml',
        '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Products" sheetId="1" r:id="rId1"/></sheets></workbook>'
    );
    $zip->addFromString(
        'xl/_rels/workbook.xml.rels',
        '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Target="worksheets/sheet1.xml"/></Relationships>'
    );
    $zip->addFromString(
        'xl/worksheets/sheet1.xml',
        '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData><row r="1"><c r="A1" t="inlineStr"><is><t>product_name</t></is></c><c r="B1" t="inlineStr"><is><t>category</t></is></c><c r="C1" t="inlineStr"><is><t>selling_price</t></is></c><c r="D1" t="inlineStr"><is><t>initial_stock_quantity</t></is></c></row><row r="2"><c r="A2" t="inlineStr"><is><t>Tea</t></is></c><c r="B2" t="inlineStr"><is><t>Drinks</t></is></c><c r="C2"><v>15.5</v></c><c r="D2"><v>8</v></c></row></sheetData></worksheet>'
    );
    $zip->close();

    try {
        $response = $this->withSession(['user_id' => $user->id])
            ->post(route('inventory.import.preview'), [
                'file' => new UploadedFile(
                    $path,
                    'products.xlsx',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    UPLOAD_ERR_OK,
                    true
                ),
            ])
            ->assertOk()
            ->assertViewHas('validCount', 1)
            ->assertViewHas('invalidCount', 0);

        $this->post(route('inventory.import.save', $response->viewData('token')))
            ->assertRedirect(route('inventory.index'));

        $this->assertDatabaseHas('products', [
            'user_id' => $user->id,
            'name' => 'Tea',
            'category' => 'Drinks',
            'category_id' => DB::table('categories')
                ->where('user_id', $user->id)
                ->where('name_key', 'drinks')
                ->value('id'),
            'item_price' => 15.5,
            'stock_quantity' => 8,
        ]);
    } finally {
        if (file_exists($path)) {
            unlink($path);
        }
    }
});

test('bulk inventory pages require store owner authentication', function () {
    $this->get(route('inventory.categories.index'))->assertRedirect(route('login'));
    $this->get(route('inventory.bulk.create'))->assertRedirect(route('login'));
    $this->get(route('inventory.bulk.restock'))->assertRedirect(route('login'));
    $this->get(route('inventory.import'))->assertRedirect(route('login'));
    $this->get(route('inventory.stock-history'))->assertRedirect(route('login'));
});

test('receipt scanner requests camera access and displays a detected total for review', function () {
    $user = User::factory()->create();

    $this->withSession([
        'user_id' => $user->id,
        'receipt_products' => [
            ['name' => 'Milk', 'quantity' => 2, 'price' => 25],
        ],
        'receipt_ocr_text' => "Milk 2 25.00\nGRAND TOTAL PHP 50.00",
        'receipt_ocr_total' => 50,
    ])->get(route('receipt.index'))
        ->assertOk()
        ->assertSee('getUserMedia', false)
        ->assertSee('Requesting camera access', false)
        ->assertSee('Receipt total detected')
        ->assertSee('₱50.00');
});

test('receipt OCR totals prefer grand total over subtotal', function () {
    $parser = new ReflectionMethod(
        ReceiptScannerController::class,
        'extractReceiptTotal'
    );
    $parser->setAccessible(true);

    expect($parser->invoke(
        app(ReceiptScannerController::class),
        "SUBTOTAL 42.00\nGRAND TOTAL PHP 50.00"
    ))->toBe(50.0);
});

test('receipt OCR extracts compact product quantities and prices', function () {
    $parser = new ReflectionMethod(
        ReceiptScannerController::class,
        'extractProducts'
    );
    $parser->setAccessible(true);

    $rows = $parser->invoke(
        app(ReceiptScannerController::class),
        "Milk 2x25.00\nBread 3 X 15.00\n"
    );

    expect($rows)->toHaveCount(2)
        ->and($rows[0]['name'])->toBe('Milk')
        ->and($rows[0]['quantity'])->toBe(2.0)
        ->and($rows[0]['price'])->toBe(25.0)
        ->and($rows[1]['name'])->toBe('Bread')
        ->and($rows[1]['quantity'])->toBe(3.0)
        ->and($rows[1]['price'])->toBe(15.0);
});

test('sell page displays database categories and category product counts', function () {
    $user = User::factory()->create();
    $categoryId = DB::table('categories')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Sabon',
        'name_key' => 'sabon',
        'icon' => 'care',
        'color' => '#ec4899',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('products')->insert([
        [
            'user_id' => $user->id,
            'name' => 'Bath Soap',
            'category_id' => $categoryId,
            'category' => 'Sabon',
            'unit' => 'piece',
            'unit_price' => 25,
            'item_price' => 25,
            'stock_quantity' => 16,
            'low_stock_threshold' => 5,
            'created_at' => now(),
        ],
        [
            'user_id' => $user->id,
            'name' => 'Rice',
            'category_id' => null,
            'category' => 'Food',
            'unit' => 'piece',
            'unit_price' => 58,
            'item_price' => 58,
            'stock_quantity' => 8,
            'low_stock_threshold' => 5,
            'created_at' => now(),
        ],
    ]);

    $this->withSession(['user_id' => $user->id])
        ->get(route('sell.index'))
        ->assertOk()
        ->assertSee('All Products')
        ->assertSee('Sabon')
        ->assertSee('1 product')
        ->assertSee('data-category-key="category-'.$categoryId.'"', false)
        ->assertSee('data-category-key="category-'.$categoryId.'"', false)
        ->assertSee('class="product-list is-hidden"', false)
        ->assertSee('class="category-view-heading is-hidden"', false)
        ->assertSee('Back to Product List')
        ->assertSee('Bath Soap');
});

test('sell page displays available stock and low-stock status', function () {
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Low Stock Milk',
        'category' => 'Drinks',
        'unit' => 'piece',
        'unit_price' => 25,
        'item_price' => 25,
        'stock_quantity' => 3,
        'low_stock_threshold' => 5,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->get(route('sell.index'))
        ->assertOk()
        ->assertSee('Low Stock Milk')
        ->assertSee('Low stock: 3')
        ->assertSee('data-stock="3"', false)
        ->assertSee('max="3"', false);

    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'stock_quantity' => 3,
    ]);
});

test('receipt import updates matching stock without overwriting product details', function () {
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Coca-Cola 330ml',
        'category' => 'Drinks',
        'unit' => 'piece',
        'unit_price' => 8.25,
        'item_price' => 8.25,
        'stock_quantity' => 6,
        'low_stock_threshold' => 2,
        'created_at' => now(),
    ]);

    $this->withSession([
        'user_id' => $user->id,
        'receipt_products' => [['name' => 'Coca Cola 330ml']],
    ])->post(route('receipt.import'), [
        'import_mode' => 'update_stock',
        'products' => [[
            'name' => 'Coca Cola 330ml',
            'category' => 'Changed category',
            'measurement_value' => 12,
            'unit' => 'Box',
            'selling_price' => 99,
            'package_price' => 120,
            'quantity' => 2,
            'low_stock_threshold' => 99,
        ]],
    ])->assertRedirect(route('inventory.index'));

    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'name' => 'Coca-Cola 330ml',
        'category' => 'Drinks',
        'unit' => 'piece',
        'unit_price' => 8.25,
        'item_price' => 8.25,
        'stock_quantity' => 8,
        'low_stock_threshold' => 2,
    ]);
    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $productId,
        'movement_type' => 'receipt_import',
        'quantity' => 2,
        'stock_before' => 6,
        'stock_after' => 8,
    ]);
});

test('receipt import skips matching products when add-new mode is selected', function () {
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Coca-Cola 330ml',
        'category' => 'Drinks',
        'unit' => 'piece',
        'unit_price' => 8.25,
        'item_price' => 8.25,
        'stock_quantity' => 6,
        'low_stock_threshold' => 2,
        'created_at' => now(),
    ]);

    $this->withSession([
        'user_id' => $user->id,
        'receipt_products' => [['name' => 'Coca Cola 330ml']],
    ])->post(route('receipt.import'), [
        'import_mode' => 'add_new',
        'products' => [[
            'name' => 'Coca Cola 330ml',
            'category' => 'Changed category',
            'unit' => 'Box',
            'selling_price' => 99,
            'quantity' => 2,
            'low_stock_threshold' => 99,
        ]],
    ])->assertRedirect(route('inventory.index'));

    $this->assertDatabaseCount('products', 1);
    $this->assertDatabaseCount('stock_movements', 0);
    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'category' => 'Drinks',
        'unit' => 'piece',
        'stock_quantity' => 6,
    ]);
});

test('all bulk inventory screens render for an authenticated store owner', function () {
    $user = User::factory()->create();
    $this->withSession(['user_id' => $user->id]);

    $this->get(route('inventory.bulk.create'))->assertOk();
    $this->get(route('inventory.bulk.restock'))->assertOk();
    $this->get(route('inventory.import'))->assertOk();
    $this->get(route('inventory.stock-history'))->assertOk();
});

test('cash sales record items and decrement inventory', function () {
    $user = User::factory()->create();
    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Rice',
        'unit' => 'piece',
        'unit_price' => 20,
        'item_price' => 20,
        'stock_quantity' => 5,
        'low_stock_threshold' => 1,
        'created_at' => now(),
    ]);

    $this->withSession([
        'user_id' => $user->id,
        'sell_cart' => [
            $productId => [
                'product_id' => $productId,
                'price' => 20,
                'quantity' => 2,
            ],
        ],
    ])->post(route('sell.complete'), [
        'payment_type' => 'cash',
        'amount_received' => 50,
    ])->assertRedirect(route('sell.index'));

    $this->assertDatabaseHas('sales', [
        'user_id' => $user->id,
        'sale_type' => 'cash',
        'total_amount' => 40,
    ]);
    $this->assertDatabaseHas('sale_items', [
        'product_id' => $productId,
        'quantity' => 2,
    ]);
    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'stock_quantity' => 3,
    ]);
    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $productId,
        'movement_type' => 'sale',
        'quantity' => 2,
        'stock_before' => 5,
        'stock_after' => 3,
    ]);
});

test('fractional inventory and sale quantities are stored without truncation', function () {
    expect(Schema::getColumnType('products', 'stock_quantity'))->toBe('numeric')
        ->and(Schema::getColumnType('products', 'low_stock_threshold'))->toBe('numeric')
        ->and(Schema::getColumnType('sale_items', 'quantity'))->toBe('numeric')
        ->and(Schema::getColumnType('transactions', 'quantity'))->toBe('numeric');

    $user = User::factory()->create();
    $this->travelTo(\Carbon\Carbon::parse('2026-12-10 16:30:00', 'UTC'));

    $productId = DB::table('products')->insertGetId([
        'user_id' => $user->id,
        'name' => 'Rice',
        'unit' => 'kilogram',
        'unit_price' => 10,
        'item_price' => 10,
        'stock_quantity' => 2.5,
        'low_stock_threshold' => 0.5,
        'created_at' => now(),
    ]);

    $this->withSession([
        'user_id' => $user->id,
        'sell_cart' => [
            $productId => [
                'product_id' => $productId,
                'price' => 10,
                'quantity' => 1.25,
            ],
        ],
    ])->post(route('sell.complete'), [
        'payment_type' => 'cash',
        'amount_received' => 20,
    ])->assertRedirect(route('sell.index'));

    $this->assertDatabaseHas('sale_items', [
        'product_id' => $productId,
        'quantity' => 1.25,
    ]);
    $this->assertDatabaseHas('products', [
        'id' => $productId,
        'stock_quantity' => 1.25,
    ]);
    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $productId,
        'quantity' => 1.25,
        'stock_before' => 2.5,
        'stock_after' => 1.25,
    ]);

    $response = $this->withSession(['user_id' => $user->id])
        ->get(route('dashboard'))
        ->assertOk();

    expect((float) $response->viewData('stats')['todaySales'])->toBe(12.5)
        ->and((float) $response->viewData('stats')['cashSales'])->toBe(12.5)
        ->and((float) $response->viewData('stats')['itemsSold'])->toBe(1.25);
});

test('dashboard counts credit sales under utang sales', function () {
    $user = User::factory()->create();
    $this->travelTo(\Carbon\Carbon::parse('2026-12-10 16:30:00', 'UTC'));

    DB::table('sales')->insert([
        'user_id' => $user->id,
        'sale_type' => 'credit',
        'total_amount' => 42.5,
        'created_at' => now(),
    ]);

    $response = $this->withSession(['user_id' => $user->id])
        ->get(route('dashboard'))
        ->assertOk();

    expect((float) $response->viewData('stats')['utangSales'])->toBe(42.5);
});

test('store owners can record payments against a debtor balance', function () {
    $user = User::factory()->create();
    $debtorId = DB::table('debtors')->insertGetId([
        'user_id' => $user->id,
        'full_name' => 'Customer One',
        'credit_limit' => 100,
        'created_at' => now(),
    ]);
    DB::table('transactions')->insert([
        'user_id' => $user->id,
        'debtor_id' => $debtorId,
        'type' => 'credit',
        'amount' => 25,
        'created_at' => now(),
    ]);

    $this->withSession(['user_id' => $user->id])
        ->post(route('debtors.payments.store', $debtorId), [
            'amount' => 10,
            'payment_method' => 'cash',
        ])
        ->assertRedirect(route('debtors.payments.create', $debtorId));

    $this->assertDatabaseHas('transactions', [
        'user_id' => $user->id,
        'debtor_id' => $debtorId,
        'type' => 'payment',
        'amount' => 10,
    ]);
});

test('debtor transaction history lists payments before credits and keeps chronological balances', function () {
    $user = User::factory()->create();
    $debtorId = DB::table('debtors')->insertGetId([
        'user_id' => $user->id,
        'full_name' => 'Payment Priority Customer',
        'credit_limit' => 200,
        'created_at' => now(),
    ]);

    foreach ([
        ['type' => 'credit', 'amount' => 100, 'description' => 'First credit', 'created_at' => '2026-12-01 09:00:00'],
        ['type' => 'payment', 'amount' => 40, 'description' => 'First payment', 'payment_method' => 'cash', 'created_at' => '2026-12-02 09:00:00'],
        ['type' => 'payment', 'amount' => 10, 'description' => 'Second payment', 'payment_method' => 'e_wallet', 'created_at' => '2026-12-03 09:00:00'],
        ['type' => 'credit', 'amount' => 20, 'description' => 'Second credit', 'created_at' => '2026-12-04 09:00:00'],
    ] as $transaction) {
        DB::table('transactions')->insert(array_merge($transaction, [
            'user_id' => $user->id,
            'debtor_id' => $debtorId,
        ]));
    }

    $response = $this->withSession(['user_id' => $user->id])
        ->get(route('debtors.show', $debtorId))
        ->assertOk();

    $transactions = $response->viewData('transactions')->values();

    expect($transactions->pluck('type')->all())
        ->toBe(['payment', 'payment', 'credit', 'credit'])
        ->and($transactions->pluck('description')->all())
        ->toBe(['First payment', 'Second payment', 'First credit', 'Second credit'])
        ->and(array_map(
            fn ($transaction): float => (float) $transaction->running_balance,
            $transactions->all()
        ))
        ->toBe([60.0, 50.0, 100.0, 70.0])
        ->and((float) $response->viewData('balance'))
        ->toBe(70.0);
});

test('debtor pages require debtor authentication', function () {
    $this->get(route('debtor.dashboard'))->assertRedirect(route('debtor.login'));
    $this->get(route('inventory.index'))->assertRedirect(route('login'));
});

test('debtors can log in and access their dashboard', function () {
    $debtorId = DB::table('debtors')->insertGetId([
        'full_name' => 'Customer One',
        'contact_number' => '09123456782',
        'password' => Hash::make('customer-password'),
        'credit_limit' => 100,
        'created_at' => now(),
    ]);

    $this->post(route('debtor.login.submit'), [
        'phone_number' => '09123456782',
        'password' => 'customer-password',
    ])->assertRedirect(route('debtor.dashboard'))
        ->assertSessionHas('debtor_id', $debtorId)
        ->assertSessionHas('theme_preference', 'light');

    $this->get(route('debtor.dashboard'))->assertOk();
    $this->get(route('debtor.notifications'))->assertOk();
});

test('debtor theme preference is saved and restored at login', function () {
    $debtorId = DB::table('debtors')->insertGetId([
        'full_name' => 'Customer Two',
        'contact_number' => '09123456784',
        'password' => Hash::make('customer-password'),
        'credit_limit' => 100,
        'created_at' => now(),
    ]);

    $credentials = [
        'phone_number' => '09123456784',
        'password' => 'customer-password',
    ];

    $this->post(route('debtor.login.submit'), $credentials)
        ->assertRedirect(route('debtor.dashboard'))
        ->assertSessionHas('theme_preference', 'light');

    $this->patchJson(route('debtor.profile.theme.update'), [
        'theme_preference' => 'dark',
    ])->assertOk()
        ->assertJson(['theme_preference' => 'dark']);

    $this->assertDatabaseHas('debtors', [
        'id' => $debtorId,
        'theme_preference' => 'dark',
    ]);

    $this->post(route('debtor.logout'))->assertRedirect(route('debtor.login'));
    $this->post(route('debtor.login.submit'), $credentials)
        ->assertRedirect(route('debtor.dashboard'))
        ->assertSessionHas('theme_preference', 'dark');

    $this->get(route('debtor.profile'))
        ->assertOk()
        ->assertSee('Light Mode')
        ->assertSee('Dark Mode')
        ->assertDontSee('System Default');
});
