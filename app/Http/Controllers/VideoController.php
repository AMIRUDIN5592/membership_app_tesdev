<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user->membershipType) {
            return redirect()->route('membership.select');
        }

        $videos = Video::published();

        if (!$user->membershipType->hasUnlimitedAccess()) {
            $videos = $videos->take($user->membershipType->max_videos);
        }

        $videos = $videos->get();

        return view('videos.index', compact('videos'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Video $video)
    {
        if (!$video->is_published) {
            abort(404);
        }

        return view('videos.show', compact('video'));
    }
}
