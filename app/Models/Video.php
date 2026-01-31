<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $primaryKey = 'video_id';

    protected $fillable = [
        'title',
        'description',
        'video_path'
    ];

    public function videoRequests()
    {
        return $this->hasMany(VideoRequest::class, 'video_id', 'video_id');
    }

    public function videoPermissions()
    {
        return $this->hasMany(VideoPermission::class, 'video_id', 'video_id');
    }
}
