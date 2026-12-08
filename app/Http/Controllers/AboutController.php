<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\SocialLink;
use App\Models\Education;

class AboutController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $experiences = Experience::all()->sortByDesc(function ($exp) {
            $parts = explode(' - ', $exp->year_range);
            return strtotime($parts[0] ?? '0');
        })->values();
        $expertises = Expertise::orderBy('sort_order')->get();
        $socialLinks = SocialLink::orderBy('sort_order')->get();
        $educations = Education::orderBy('sort_order')->orderBy('id')->get();

        return view('about', compact('profile', 'experiences', 'expertises', 'socialLinks', 'educations'));
    }
}