<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Link;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $profile = Profile::first();
        $experiences = Experience::orderBy('sort_order')->orderByDesc('started_at')->get();
        $educations = Education::orderBy('sort_order')->get();
        $projects = Project::published()->orderBy('sort_order')->orderByDesc('started_at')->get();
        $highlightPkm = $projects->first(fn (Project $p) => $p->kind === 'pkm' && $p->featured)
            ?? $projects->firstWhere('kind', 'pkm');
        $featuredCertificates = Certificate::published()
            ->orderByDesc('featured')
            ->orderByDesc('issue_date')
            ->limit(3)
            ->get();
        $skillsByGroup = Skill::orderBy('sort_order')->get()->groupBy('group');
        $primaryLinks = Link::active()->where('group', 'primary')->orderBy('sort_order')->get();

        $projectTechTags = $projects
            ->flatMap(fn (Project $p) => $p->tech ?? [])
            ->unique()
            ->values();

        return view('pages.portfolio', compact(
            'profile',
            'experiences',
            'educations',
            'projects',
            'highlightPkm',
            'featuredCertificates',
            'skillsByGroup',
            'primaryLinks',
            'projectTechTags'
        ));
    }

    public function contact(ContactRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        Log::info('New portfolio contact message received', [
            'from' => $validated['email'],
            'name' => $validated['name'],
        ]);

        $recipient = Profile::first()?->email ?? config('mail.from.address');
        if ($recipient) {
            try {
                Mail::raw(
                    "Pesan baru dari portofolio:\n\n".
                    "Nama: {$validated['name']}\n".
                    "Email: {$validated['email']}\n\n".
                    "Pesan:\n{$validated['message']}",
                    function ($message) use ($recipient, $validated) {
                        $message->to($recipient)
                            ->replyTo($validated['email'], $validated['name'])
                            ->subject("Pesan Portofolio dari {$validated['name']}");
                    }
                );
            } catch (\Throwable $e) {
                Log::warning('Failed to send contact email notification', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Message sent. Thank you for reaching out!',
            ]);
        }

        return back()->with('contact_success', 'Message sent. Thank you for reaching out!');
    }

    public function palette(): JsonResponse
    {
        $items = Cache::remember('command_palette_items', 3600, function () {
            $profile = Profile::first();
            $list = [
                ['id' => 'nav-portfolio', 'group' => 'Page', 'label' => 'Portfolio', 'hint' => '/', 'type' => 'url', 'value' => route('portfolio')],
                ['id' => 'nav-certificates', 'group' => 'Page', 'label' => 'Certificates (Wall of Credentials)', 'hint' => '/certificates', 'type' => 'url', 'value' => route('certificates.index')],
                ['id' => 'nav-link', 'group' => 'Page', 'label' => 'Link in Bio', 'hint' => '/link', 'type' => 'url', 'value' => route('link')],
                ['id' => 'nav-resume', 'group' => 'Page', 'label' => 'Resume / CV', 'hint' => '/resume', 'type' => 'url', 'value' => route('resume')],
                ['id' => 'nav-blog', 'group' => 'Page', 'label' => 'Blog', 'hint' => '/blog', 'type' => 'url', 'value' => route('blog.index')],
                ['id' => 'act-theme', 'group' => 'Action', 'label' => 'Toggle Dark / Light Theme', 'hint' => 'Theme', 'type' => 'action', 'value' => 'toggle-theme'],
                ['id' => 'act-email', 'group' => 'Action', 'label' => 'Copy Email Address', 'hint' => $profile->email ?? '', 'type' => 'copy', 'value' => $profile->email ?? ''],
            ];

            foreach (Project::published()->orderBy('sort_order')->get() as $project) {
                $list[] = [
                    'id' => 'proj-'.$project->id,
                    'group' => 'Project',
                    'label' => $project->title,
                    'hint' => strtoupper($project->kind),
                    'type' => 'url',
                    'value' => route('projects.show', $project->slug),
                ];
            }

            foreach (Certificate::published()->orderByDesc('issue_date')->get() as $cert) {
                $list[] = [
                    'id' => 'cert-'.$cert->id,
                    'group' => 'Cert',
                    'label' => $cert->title,
                    'hint' => $cert->issuer,
                    'type' => 'url',
                    'value' => route('certificates.index', ['id' => $cert->slug]),
                ];
            }

            return $list;
        });

        return response()->json($items);
    }
}
