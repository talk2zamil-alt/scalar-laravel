<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::orderByDesc('date')->get()]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['date' => today()])]);
    }

    public function store(Request $request)
    {
        $post = Post::create($this->check($request));

        return redirect('/admin/posts')->with('saved', $this->message($post));
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        $oldPicture = $post->picture;
        $post->update($this->check($request));

        if ($post->picture !== $oldPicture) {
            $this->deletePicture($oldPicture);
        }

        return redirect('/admin/posts')->with('saved', $this->message($post));
    }

    public function destroy(Post $post)
    {
        $post->delete();
        $this->deletePicture($post->picture);

        return redirect('/admin/posts')->with('saved', "$post->title is deleted.");
    }

    private function check(Request $request): array
    {
        $details = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'label' => ['required', 'string', 'max:60'],
            'date' => ['required', 'date'],
            'summary' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:30000'],
            'picture' => ['nullable', 'file', 'mimes:jpg,png,webp', 'max:2048'],
            'picture_text' => ['nullable', 'string', 'max:200'],
            'link' => ['nullable', 'url:http,https', 'max:200'],
            'link_text' => ['nullable', 'string', 'max:40'],
            'published' => ['required', 'boolean'],
        ], [
            'picture.*' => 'Use a JPG, PNG or WebP picture of 2 MB or less.',
        ]);

        // Keep the old picture when no new one was chosen.
        unset($details['picture']);

        if ($request->hasFile('picture')) {
            $details['picture'] = '/storage/'.$request->file('picture')->store('posts', 'public');
        }

        return $details;
    }

    // Only deletes pictures you uploaded, never the ones that came with the website.
    private function deletePicture(?string $picture): void
    {
        if ($picture && str_starts_with($picture, '/storage/')) {
            Storage::disk('public')->delete(substr($picture, strlen('/storage/')));
        }
    }

    private function message(Post $post): string
    {
        return $post->published
            ? "$post->title is saved and published."
            : "$post->title is saved as a draft. Visitors can't see it.";
    }
}
