<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoRequest;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalUsers    = User::count();
        $totalVideos   = Video::count();
        $totalRequests = VideoRequest::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalVideos',
            'totalRequests'
        ));
    }
    public function customerDashboard()
    {
        $userId = auth()->user()->user_id;

        $availableVideos = Video::count();

        $myRequests = VideoRequest::where('user_id', $userId)->count();

        $accessibleVideos = Video::whereHas('videoPermissions', function ($q) use ($userId) {
            $q->where('user_id', $userId)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now());
        })->count();

        return view('customer.dashboard', compact(
            'availableVideos',
            'myRequests',
            'accessibleVideos'
        ));
    }
}
