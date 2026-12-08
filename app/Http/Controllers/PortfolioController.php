<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use App\Models\SocialLink;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order', 'asc')->paginate(9);
        $socialLinks = SocialLink::orderBy('sort_order')->get();
        return view('portfolio.index', compact('projects', 'socialLinks'));
    }

    public function show(string $key)
    {
        $project = Project::query()->where('public_id', $key)->first();

        if (! $project && ctype_digit($key)) {
            $legacy = Project::query()->find((int) $key);

            if ($legacy) {
                return redirect()->route('portfolio.show', $legacy->public_id, 301);
            }
        }

        abort_if(! $project, 404);

        $socialLinks = SocialLink::orderBy('sort_order')->get();
        $related = Project::query()->where('id', '!=', $project->id)->orderBy('sort_order')->take(3)->get();

        return view('portfolio.show', compact('project', 'socialLinks', 'related'));
    }
}
