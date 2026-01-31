<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\VideoPermission;

use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{

    public function index()
    {
        $videos = Video::latest()->paginate(10);
        return view('admin.video.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'video' => 'required|mimes:mp4,mov,avi|max:51200'
        ]);

        $path = $request->file('video')->store('videos', 'public');

        Video::create([
            'title' => $request->title,
            'description' => $request->description,
            'video_path' => $path
        ]);

        return redirect()->route('index-video')
            ->with('success', 'Video berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('admin.video.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'video' => 'nullable|mimes:mp4,mov,avi|max:51200'
        ]);

        if ($request->hasFile('video')) {
            Storage::disk('public')->delete($video->video_path);
            $video->video_path = $request->file('video')->store('videos', 'public');
        }

        $video->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('index-video')
            ->with('success', 'Video berhasil diupdate');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        Storage::disk('public')->delete($video->video_path);
        $video->delete();

        return back()->with('success', 'Video dihapus');
    }

    public function watch($id)
    {
        $permission = VideoPermission::where('user_id', auth()->user()->user_id)
            ->where('video_id', $id)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->first();

        if (!$permission) {
            return redirect()->route('customer-accessible-videos')
                ->with('error', 'Akses tidak valid atau sudah habis');
        }

        $video = Video::findOrFail($id);

        return view('customer.video.accessible.watch', compact('video','permission'));
    }
}
