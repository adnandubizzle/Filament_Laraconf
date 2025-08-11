<?php

namespace App\Http\Controllers;

use App\Models\Talk;

class PublicTalkController extends Controller
{
    public function show($slug)
    {
        $talk = Talk::where('slug', $slug)->firstOrFail();
        return view('public.talks.show', compact('talk'));
    }
}
