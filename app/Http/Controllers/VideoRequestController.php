<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\VideoRequest;
use App\Models\VideoPermission;

class VideoRequestController extends Controller
{

    public function availableVideos()
    {
        $videos = Video::all();
        return view('customer.video.available.index', compact('videos'));
    }
    public function accessibleVideos()
    {
        $userId = auth()->user()->user_id;

        $videos = Video::whereHas('videoPermissions', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with([
                'videoPermissions' => function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                    ->orderBy('end_time', 'desc')
                    ->limit(1); 
                },
                'videoRequests' => function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                    ->latest()
                    ->limit(1)
                    ->select('video_id', 'user_id', 'status', 'created_at', 'updated_at');
                }
            ])
            ->get()
            ->sortByDesc(function ($video) {
    
                $permission = $video->videoPermissions->first();
                if (!$permission) return 0;
                
                $isActive = now()->between($permission->start_time, $permission->end_time);
                return $isActive ? 1 : 0;
            });

        return view('customer.video.accessible.index', compact('videos'));
    }


    public function requestAccess($id)
    {
        $userId = auth()->user()->user_id;

        // 1. Cek request pending
        $pending = VideoRequest::where('user_id', $userId)
            ->where('video_id', $id)
            ->where('status', 'pending')
            ->exists();

        if ($pending) {
            return back()->with('error', 'Permintaan masih menunggu persetujuan admin');
        }

        // 2. Cek akses masih aktif
        $activePermission = VideoPermission::where('user_id', $userId)
            ->where('video_id', $id)
            ->where('end_time', '>=', now())
            ->exists();

        if ($activePermission) {
            return back()->with('error', 'Akses video masih aktif');
        }

        // 3. Buat request baru
        VideoRequest::create([
            'user_id' => $userId,
            'video_id' => $id,
            'status' => 'pending',
            'requested_at' => now()
        ]);

        return back()->with('success', 'Permintaan dikirim ke admin');
    }


    public function index()
    {
        $requests = VideoRequest::with(['user', 'video'])
            ->orderBy('requested_at', 'desc')
            ->get();

        return view('admin.video.approval', compact('requests'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'duration' => 'required|integer|min:1'
        ]);

        $videoRequest = VideoRequest::findOrFail($id);

        if ($videoRequest->status !== 'pending') {
            return back()->with('error', 'Request sudah diproses');
        }

        $duration = (int) $request->duration;

        $videoRequest->update([
            'status' => 'approved'
        ]);

        VideoPermission::create([
            'user_id'    => $videoRequest->user_id,
            'video_id'   => $videoRequest->video_id,
            'start_time' => now(),
            'end_time'   => now()->addHours($duration)
        ]);

        return back()->with('success', 'Request disetujui');
    }

    public function reject($id)
    {
        $request = VideoRequest::findOrFail($id);

        if ($request->status !== 'pending') {
            return back()->with('error', 'Request sudah diproses');
        }

        $request->update([
            'status' => 'rejected'
        ]);

        return back()->with('success', 'Request berhasil ditolak');
    }


    public function myRequests()
    {
        $userId = auth()->user()->user_id;

        $requests = VideoRequest::with([
                'video',
                'permission'
            ])
            ->where('user_id', $userId)
            ->orderBy('requested_at', 'desc')
            ->get();

        return view('customer.video.requested.index', compact('requests'));
    }

}
