<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Upload extends Model
{
    protected $fillable = [
        'upload_key','original_name','size','mime','total_chunks',
        'received_chunks','status','checksum','storage_path','chunks_dir',
        'error_message','completed_at'
    ];


    protected $casts = [
        'received_chunks' => 'array',
        'completed_at' => 'datetime',
    ];
}