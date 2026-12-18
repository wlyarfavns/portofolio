<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Profile;
use Illuminate\View\View;

class LinkController extends Controller
{
    public function index(): View
    {
        $profile = Profile::first();
        $primaryLinks = Link::active()->where('group', 'primary')->orderBy('sort_order')->get();
        $secondaryLinks = Link::active()->where('group', 'secondary')->orderBy('sort_order')->get();

        return view('pages.link', compact('profile', 'primaryLinks', 'secondaryLinks'));
    }
}
