<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\Project;
use App\Models\SocialLink;
use App\Models\Service;
use App\Models\Testimonial;

use App\Models\Certificate;
use App\Models\Education;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $experiences = Experience::all()->sortByDesc(function ($exp) {
            $parts = explode(' - ', $exp->year_range);
            return strtotime($parts[0] ?? '0');
        })->values();
        $expertises = Expertise::orderBy('sort_order')->get();
        $latestWorks = Project::orderBy('sort_order')->take(2)->get();
        $certificates = Certificate::orderBy('id', 'asc')->get();
        $socialLinks = SocialLink::orderBy('sort_order')->get();
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $testimonials = Testimonial::orderBy('sort_order')->orderBy('id')->get();
        $educations = Education::orderBy('sort_order')->orderBy('id')->get();

        $stats = [
            'years' => max(0, (int) date('Y') - (int) ($profile->start_year ?? (int) date('Y'))),
            'projects' => Project::count(),
            'certificates' => Certificate::count(),
            'expertises' => Expertise::count(),
        ];

        return view('home', compact('profile', 'experiences', 'expertises', 'latestWorks', 'certificates', 'socialLinks', 'services', 'testimonials', 'educations', 'stats'));
    }
}
