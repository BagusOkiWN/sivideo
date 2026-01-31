<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\VideoPermission;

class VideoRequest extends Model
{
    protected $primaryKey = 'video_request_id';

    protected $fillable = [
        'user_id',
        'video_id',
        'status',
        'requested_at'
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function video()
    {
        return $this->belongsTo(Video::class, 'video_id', 'video_id');
    }

    public function permission()
    {
        return $this->hasOne(
            VideoPermission::class,
            'video_id',  
            'video_id'   
        )->where('user_id', $this->user_id);
    }
}

