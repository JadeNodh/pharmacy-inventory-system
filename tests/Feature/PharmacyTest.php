<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PharmacyTest extends TestCase
{
    use RefreshDatabase;

    private const MEDICINE = ['medicine_name' => 'Aspirin', 'category' => 'Pain relief', 'batch_number' => 'A-1', 'expiry_date' => '2027-06-01', 'quantity' => 50, 'unit_price' => '3.25'];

    private const ITEM = ['item_name' => 'Gauze', 'item_code' => 'G-1', 'supplier_name' => 'Sample Supplier', 'stock_quantity' => 30, 'reorder_level' => 10, 'purchase_price' => '99.90'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-24 09:00:00');
        $this->actingAs(User::factory()->create());
    }

    public function test_every_page_needs_a_login(): void
    {
        auth()->logout();
        foreach (['/', '/medicines', '/medicines/create', '/inventories', '/reports/medicines', '/reports/expiry', '/reports/low-stock', '/reports/inventory', '/reports/search'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }
        $this->post('/medicines', self::MEDICINE)->assertRedirect('/login');
        $this->assertDatabaseEmpty('medicines');
    }

    public function test_staff_can_log_in_and_out(): void
    {
        auth()->logout();
        User::factory()->create(['email' => 'staff@example.com', 'password' => 'right-password']);

        $this->post('/login', ['email' => 'staff@example.com', 'password' => 'wrong-password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => 'staff@example.com', 'password' => 'right-password'])->assertRedirect('/medicines');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_repeated_wrong_passwords_are_slowed_down(): void
    {
        auth()->logout();
        User::factory()->create(['email' => 'staff@example.com', 'password' => 'right-password']);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'staff@example.com', 'password' => 'wrong-password']);
        }

        $this->post('/login', ['email' => 'staff@example.com', 'password' => 'right-password'])->assertSessionHasErrors('email');
        $this->travel(61)->seconds();
        $this->post('/login', ['email' => 'staff@example.com', 'password' => 'right-password'])->assertRedirect('/medicines');
    }

    public function test_a_medicine_can_be_added_edited_and_deleted(): void
    {
        $this->post('/medicines', self::MEDICINE)->assertRedirect('/medicines');
        $medicine = Medicine::sole();
        $this->get("/medicines/{$medicine->id}/edit")->assertOk()->assertSee('value="2027-06-01"', false);
        $this->put("/medicines/{$medicine->id}", ['quantity' => 12] + self::MEDICINE)->assertRedirect('/medicines');
        $this->assertSame(12, $medicine->refresh()->quantity);
        $this->get('/medicines')->assertSee('Aspirin')->assertSee('1 Jun 2027');
        $this->delete("/medicines/{$medicine->id}")->assertRedirect('/medicines');
        $this->assertDatabaseEmpty('medicines');
    }

    public function test_an_item_can_be_added_edited_and_deleted(): void
    {
        $this->post('/inventories', self::ITEM)->assertRedirect('/inventories');
        $item = Inventory::sole();
        $this->get("/inventories/{$item->id}/edit")->assertOk()->assertSee('value="G-1"', false);
        $this->put("/inventories/{$item->id}", ['stock_quantity' => 5] + self::ITEM)->assertRedirect('/inventories');
        $this->assertSame(5, $item->refresh()->stock_quantity);
        $this->delete("/inventories/{$item->id}")->assertRedirect('/inventories');
        $this->assertDatabaseEmpty('inventories');
    }

    public function test_bad_values_are_refused_and_explained(): void
    {
        foreach (['medicine_name' => '', 'expiry_date' => '2027-02-30', 'quantity' => -1, 'unit_price' => '-0.01'] as $field => $value) {
            $this->post('/medicines', [$field => $value] + self::MEDICINE)->assertSessionHasErrors($field);
        }
        foreach (['item_code' => '', 'stock_quantity' => 'ten', 'reorder_level' => -1, 'purchase_price' => '1.234'] as $field => $value) {
            $this->post('/inventories', [$field => $value] + self::ITEM)->assertSessionHasErrors($field);
        }
        $this->assertDatabaseEmpty('medicines');
        $this->assertDatabaseEmpty('inventories');

        $this->followingRedirects()->from('/medicines/create')->post('/medicines', ['quantity' => -1] + self::MEDICINE)
            ->assertSee('must be at least 0')->assertSee('value="Aspirin"', false);
    }

    public function test_batches_and_codes_are_not_repeated(): void
    {
        $this->post('/medicines', self::MEDICINE);
        $this->post('/medicines', self::MEDICINE)->assertSessionHasErrors('batch_number');
        $this->post('/medicines', ['medicine_name' => 'Ibuprofen'] + self::MEDICINE);
        $this->assertDatabaseCount('medicines', 2);
        $this->post('/inventories', self::ITEM);
        $this->post('/inventories', self::ITEM)->assertSessionHasErrors('item_code');
    }

    public function test_the_expiry_report_covers_expired_and_the_next_30_days(): void
    {
        foreach (['Yesterday' => '2026-12-23', 'Today' => '2026-12-24', 'Day30' => '2027-01-23', 'Day31' => '2027-01-24'] as $name => $date) {
            Medicine::create(['medicine_name' => $name, 'expiry_date' => $date] + self::MEDICINE);
        }

        $this->get('/reports/expiry')->assertDontSee('Day31')
            ->assertSeeInOrder(['Yesterday', 'Expired</span>', 'Today', 'Expiring soon</span>', 'Day30', 'Expiring soon</span>'], false);
    }

    public function test_the_low_stock_report_includes_items_at_their_reorder_level(): void
    {
        foreach (['Nine' => 9, 'Ten' => 10] as $name => $quantity) {
            Medicine::create(['medicine_name' => $name, 'quantity' => $quantity] + self::MEDICINE);
        }
        foreach (['Below' => 9, 'Exactly' => 10, 'Above' => 11] as $name => $stock) {
            Inventory::create(['item_name' => $name, 'stock_quantity' => $stock] + self::ITEM);
        }

        $this->get('/reports/low-stock')->assertSee('<td>Nine</td>', false)->assertDontSee('<td>Ten</td>', false)
            ->assertSee('<td>Below</td>', false)->assertSee('<td>Exactly</td>', false)->assertDontSee('<td>Above</td>', false);
    }

    public function test_search_finds_names_batches_and_codes(): void
    {
        Medicine::create(self::MEDICINE);
        Inventory::create(self::ITEM);

        $this->get('/reports/search?search=aSPI')->assertSee('<td>Aspirin</td>', false)->assertSee('No items found.');
        $this->get('/reports/search?search=g-1')->assertSee('<td>Gauze</td>', false)->assertSee('No medicines found.');
        $this->get('/reports/search?search=%25')->assertSee('No medicines found.');
        $this->get('/reports/search')->assertOk()->assertDontSee('Aspirin');
    }

    public function test_staff_accounts_are_added_from_the_command_line(): void
    {
        $add = fn (string $password) => $this->artisan('staff:add')->expectsQuestion('Name', 'New Person')
            ->expectsQuestion('Email', 'new@example.com')->expectsQuestion('Password, at least 8 characters', $password);

        $add('short')->assertFailed()->run();
        $add('long-enough')->assertSuccessful()->run();
        $this->assertTrue(auth()->validate(['email' => 'new@example.com', 'password' => 'long-enough']));
    }

    public function test_the_sample_data_can_be_added_twice_and_fills_every_page(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);
        $this->assertSame([7, 5], [Medicine::count(), Inventory::count()]);
        foreach (['/medicines', '/inventories', '/reports/medicines', '/reports/expiry', '/reports/low-stock', '/reports/inventory'] as $page) {
            $this->get($page)->assertOk()->assertSee('<td>', false);
        }
    }
}
