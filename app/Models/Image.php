<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Image extends Model
{
    protected $fillable = [
        'upload_id','model_type','model_id','is_primary','variants',
        'width','height','mime','bytes'
    ];


    protected $casts = [
        'variants' => 'array',
        'is_primary' => 'boolean',
    ];


    public function upload()
    {
         return $this->belongsTo(Upload::class);
    }
}