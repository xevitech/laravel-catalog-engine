<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Upload;
use Illuminate\Support\Facades\DB;

class ProductUpsertService
{
    /**
     * Upsert product data from CSV row.
     *
     * @param array $row [ 'sku' => '', 'name' => '', 'price' => '', 'primary_image_upload_id' => null ]
     * @return array ['status' => 'created'|'updated'|'invalid', 'product' => Product|null]
     */
    public function upsert(array $row)
    {
        if (empty($row['sku']) || empty($row['name']) || empty($row['price'])) {
            return ['status' => 'invalid', 'product' => null];
        }

        return DB::transaction(function () use ($row) {
            $product = Product::where('sku', $row['sku'])->lockForUpdate()->first();
            $status = $product ? 'updated' : 'created';

            if (!$product) {
                $product = new Product();
                $product->sku = $row['sku'];
            }

            $product->name = $row['name'];
            $product->price = $row['price'];
            $product->save();

            if (!empty($row['primary_image_upload_id'])) {
                $this->attachPrimaryImage($product, $row['primary_image_upload_id']);
            }

            return ['status' => $status, 'product' => $product];
        });
    }

    /**
     * Attach primary image to product (idempotent).
     */
    protected function attachPrimaryImage(Product $product, int $uploadId)
    {
        $upload = Upload::where('id', $uploadId)->where('status', 'complete')->first();
        if (!$upload) return;

        if ($product->primary_image_upload_id === $uploadId) return;

        $product->primary_image_upload_id = $uploadId;
        $product->save();
    }
}
