<?php

namespace App\Providers;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Link;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Support\ImageProcessor;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            $siteProfile = null;
            try {
                if (Schema::hasTable('profiles')) {
                    $siteProfile = once(fn () => Profile::first());
                }
            } catch (\Throwable) {
                $siteProfile = null;
            }
            $view->with('siteProfile', $siteProfile);
        });

        $flushCache = function () {
            Cache::forget('site_profile');
            Cache::forget('portfolio_page_data');
            Cache::forget('command_palette_items');
        };

        foreach ([Profile::class, Experience::class, Education::class, Project::class, Certificate::class, Skill::class, Post::class, Link::class] as $model) {
            $model::saved($flushCache);
            $model::deleted($flushCache);
        }

        Certificate::saving(function (Certificate $cert) {
            if ($cert->isDirty('image') && $cert->image) {
                $cert->image = ImageProcessor::toWebp($cert->image, 1400, 84);
            }
        });

        Profile::saving(function (Profile $profile) {
            if ($profile->isDirty('avatar') && $profile->avatar) {
                $profile->avatar = ImageProcessor::toWebp($profile->avatar, 400, 86);
            }
        });

        Project::saving(function (Project $project) {
            if ($project->isDirty('cover') && $project->cover) {
                $project->cover = ImageProcessor::toWebp($project->cover, 1400, 84);
            }
        });
    }
}
