<?php

use App\Models\Certificate;
use App\Models\Post;
use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('renders all primary public routes with status 200', function () {
    $this->get('/')->assertOk()->assertSee('Willy Arif Avines');
    $this->get('/certificates')->assertOk()->assertSee('Certificates');
    $this->get('/link')->assertOk()->assertSee('Willy Arif Avines');
    $this->get('/resume')->assertOk()->assertSee('Resume');
    $this->get('/blog')->assertOk()->assertSee('blog');
});

it('renders project and blog detail routes', function () {
    $project = Project::published()->firstOrFail();
    $this->get(route('projects.show', $project->slug))
        ->assertOk()
        ->assertSee($project->title);

    $post = Post::published()->firstOrFail();
    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertSee($post->title);
});

it('excludes unpublished certificates and supports ?id=slug deep link', function () {
    $published = Certificate::published()->firstOrFail();

    $unpublished = Certificate::create([
        'slug' => 'secret-draft-cert',
        'title' => 'Hidden Draft Certificate',
        'issuer' => 'Draft Issuer',
        'category' => 'web',
        'issue_date' => '2026-01-01',
        'image' => 'certificates/placeholder.webp',
        'is_published' => false,
    ]);

    $this->get('/certificates?id='.$published->slug)
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($unpublished->title);
});

it('renders system routes llms.txt, rss.xml, and sitemap.xml', function () {
    $this->get('/llms.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
        ->assertSee('Willy Arif Avines');

    $this->get('/rss.xml')
        ->assertOk()
        ->assertSee('<rss', false);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
        ->assertSee('<urlset', false);
});

it('validates and stores contact form submissions and blocks honeypot', function () {
    $this->post('/contact', [
        'name' => 'Recruiter Name',
        'email' => 'hr@company.com',
        'message' => 'We would like to invite you for a Laravel developer interview.',
    ])->assertRedirect();

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'hr@company.com',
    ]);

    // Honeypot filled should fail validation
    $this->post('/contact', [
        'name' => 'Bot',
        'email' => 'bot@spam.com',
        'message' => 'Spam message content here.',
        'website' => 'http://spam.com',
    ])->assertSessionHasErrors('website');
});

it('serves certificate images via /storage fallback route', function () {
    $cert = Certificate::published()->firstOrFail();
    $this->get('/storage/'.ltrim($cert->image, '/'))
        ->assertOk();
});
