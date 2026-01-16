namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_item()
    {
        $response = $this->postJson('/api/items', [
            'name' => 'Test',
            'description' => 'Desc',
            'code' => 'ABC123',
            'status' => 'active',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['uuid', 'name', 'code', 'status']);
    }

    public function test_can_list_items()
    {
        Item::factory()->create();
        $this->getJson('/api/items')->assertStatus(200);
    }

    public function test_can_filter_by_status()
    {
        Item::factory()->create(['status' => 'inactive']);
        $this->getJson('/api/items?status=inactive')
             ->assertJsonCount(1);
    }

    public function test_can_update_item()
    {
        $item = Item::factory()->create();
        $this->putJson("/api/items/{$item->id}", [
            'name' => 'Updated',
            'description' => 'Updated',
            'code' => 'NEW123',
            'status' => 'inactive',
        ])->assertStatus(200);
    }
}
