<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoPermission extends Model
{
    protected $primaryKey = 'video_permission_id';

    protected $fillable = [
        'user_id',
        'video_id',
        'start_time',
        'end_time'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function video()
    {
        return $this->belongsTo(Video::class, 'video_id', 'video_id');
    }

    public function isActive()
    {
        return now()->between($this->start_time, $this->end_time);
    }
}


