<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // A post can have three pictures: the main one, and two for the moving preview.
    private const PICTURES = ['picture', 'computer_picture', 'phone_picture'];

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
        $oldPictures = $post->only(self::PICTURES);
        $post->update($this->check($request));

        foreach ($oldPictures as $name => $oldPicture) {
            if ($oldPicture !== $post->$name) {
                $this->deletePicture($oldPicture);
            }
        }

        return redirect('/admin/posts')->with('saved', $this->message($post));
    }

    public function destroy(Post $post)
    {
        $post->delete();

        foreach (self::PICTURES as $name) {
            $this->deletePicture($post->$name);
        }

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
            'picture_text' => ['nullable', 'string', 'max:200'],
            'link' => ['nullable', 'regex:~^(https?://[^\s/]+|/[a-z0-9-])\S*$~i', 'max:200'],
            'link_text' => ['nullable', 'string', 'max:40'],
            'published' => ['required', 'boolean'],
            'business' => ['nullable', 'string', 'max:30'],
            ...array_fill_keys(self::PICTURES, ['nullable', 'file', 'mimes:jpg,png,webp', 'max:2048']),
        ], [
            ...array_fill_keys(array_map(fn ($name) => "$name.*", self::PICTURES), 'Use a JPG, PNG or WebP picture of 2 MB or less.'),
            'link.regex' => 'Start the address with https://, or with / for a page on this website.',
        ]);

        foreach (self::PICTURES as $name) {
            // Keep the old picture when no new one was chosen.
            unset($details[$name]);

            if ($request->hasFile($name)) {
                $details[$name] = '/storage/'.$request->file($name)->store('posts', 'public');
            }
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
