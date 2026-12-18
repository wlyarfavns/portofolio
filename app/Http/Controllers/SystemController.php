<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\Response;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SystemController extends Controller
{
    public function llms(): Response
    {
        $profile = Profile::first();
        $projects = Project::published()->orderBy('sort_order')->get();
        $certificates = Certificate::published()->orderByDesc('issue_date')->get();
        $posts = Post::published()->orderByDesc('published_at')->get();

        $lines = [
            '# '.($profile->name ?? 'Willy Arif Avines'),
            '',
            '> '.($profile->role ?? 'Web Developer (Laravel)').' — '.($profile->graduation_label ?? 'Class of 2027'),
            '',
            '## Profile',
            '- City: '.($profile->city ?? 'Indonesia'),
            '- Status: '.($profile->availability_status ?? 'Open to work'),
            '- Portfolio: '.route('portfolio'),
            '- Certificates: '.route('certificates.index'),
            '- Resume: '.route('resume'),
            '- Links: '.route('link'),
            '- Blog: '.route('blog.index'),
            '',
            '## Projects',
        ];

        foreach ($projects as $project) {
            $lines[] = "- [{$project->title}](".route('projects.show', $project->slug)."): {$project->summary}";
        }

        $lines[] = '';
        $lines[] = '## Certificates';
        foreach ($certificates as $cert) {
            $lines[] = "- {$cert->title} ({$cert->issuer}, {$cert->issue_date->format('Y-m-d')}): ".route('certificates.index', ['id' => $cert->slug]);
        }

        $lines[] = '';
        $lines[] = '## Blog Posts';
        foreach ($posts as $post) {
            $lines[] = "- [{$post->title}](".route('blog.show', $post->slug).')';
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    public function sitemap(): Response
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(route('portfolio'))->setPriority(1.0))
            ->add(Url::create(route('certificates.index'))->setPriority(0.9))
            ->add(Url::create(route('link'))->setPriority(0.7))
            ->add(Url::create(route('resume'))->setPriority(0.8))
            ->add(Url::create(route('blog.index'))->setPriority(0.8));

        foreach (Project::published()->get() as $project) {
            $sitemap->add(Url::create(route('projects.show', $project->slug))->setLastModificationDate($project->updated_at));
        }

        foreach (Post::published()->get() as $post) {
            $sitemap->add(Url::create(route('blog.show', $post->slug))->setLastModificationDate($post->updated_at));
        }

        return response($sitemap->render(), 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
