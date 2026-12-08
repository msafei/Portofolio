<?php

namespace App\Http\Controllers;

use App\Models\Project;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $urls = [
            route('home'),
            route('about'),
            route('portfolio.index'),
            route('certificates.index'),
        ];

        foreach (Project::query()->pluck('public_id') as $publicId) {
            $urls[] = route('portfolio.show', $publicId);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url).'</loc></url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}