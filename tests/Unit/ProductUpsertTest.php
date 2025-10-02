<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Services\ProductUpsertService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductUpsertTest extends TestCase
{
    use RefreshDatabase;

    public function test_upsert_creates_and_updates_product()
    {
        $service = new ProductUpsertService();

        $row = ['sku' => 'SKU123', 'name' => 'Product One', 'price' => 99.99];
        $result = $service->upsert($row);
        $this->assertEquals('created', $result['status']);
        $this->assertDatabaseHas('products', ['sku' => 'SKU123', 'name' => 'Product One']);

        $rowUpdate = ['sku' => 'SKU123', 'name' => 'Product One Updated', 'price' => 109.99];
        $result2 = $service->upsert($rowUpdate);
        $this->assertEquals('updated', $result2['status']);
        $this->assertDatabaseHas('products', ['sku' => 'SKU123', 'name' => 'Product One Updated']);
    }
}
