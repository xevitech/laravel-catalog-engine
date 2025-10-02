<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Product extends Model
{
    protected $fillable = ['sku','name','price','description','primary_image_id'];


    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'model_id')
        ->where('model_type', self::class);
    }


    public function primaryImage(): BelongsTo
    {
        return $this->belongsTo(Image::class, 'primary_image_id');
    }
}