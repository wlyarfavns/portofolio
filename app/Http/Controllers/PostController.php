<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()
            ->orderByDesc('published_at')
            ->get();

        return view('pages.blog.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        $html = Str::markdown($post->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        // Inject heading IDs and build Table of Contents
        $toc = [];
        $html = preg_replace_callback('/<(h[23])>(.*?)<\/\1>/is', function ($matches) use (&$toc) {
            $tag = $matches[1];
            $text = strip_tags($matches[2]);
            $id = Str::slug($text);
            $toc[] = [
                'level' => $tag === 'h2' ? 2 : 3,
                'id' => $id,
                'text' => $text,
            ];

            return "<{$tag} id=\"{$id}\">{$matches[2]}</{$tag}>";
        }, $html) ?? $html;

        return view('pages.blog.show', compact('post', 'html', 'toc'));
    }
}
