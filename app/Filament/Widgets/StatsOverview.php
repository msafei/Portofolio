<?php

namespace App\Filament\Widgets;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        return [
            Stat::make('Projects', Project::count())->color('primary'),
            Stat::make('Certificates', Certificate::count())->color('primary'),
            Stat::make('Experiences', Experience::count())->color('primary'),
            Stat::make('Expertises', Expertise::count())->color('primary'),
            Stat::make('Education', Education::count())->color('primary'),
            Stat::make('Services', Service::count())->color('primary'),
            Stat::make('Testimonials', Testimonial::count())->color('primary'),
            Stat::make('Users', User::count())->color('primary'),
        ];
    }
}