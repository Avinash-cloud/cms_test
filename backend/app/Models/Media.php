<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'filename', 'mime', 'disk', 'size',
        'mediable_id', 'mediable_type',
        'alt_text', 'title'
    ];

    public function mediable()
    {
        return $this->morphTo();
    }

    // URL accessor
    public function getUrlAttribute()
    {
        return Storage::disk($this->disk)->url($this->filename);
    }
}
