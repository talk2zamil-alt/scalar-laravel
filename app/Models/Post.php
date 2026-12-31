<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

#[Fillable(['title', 'label', 'date', 'summary', 'body', 'picture', 'picture_text', 'link', 'link_text', 'published', 'business', 'computer_picture', 'phone_picture'])]
class Post extends Model
{
    use HasSlug;

    protected function casts(): array
    {
        return ['date' => 'date', 'published' => 'boolean'];
    }

    // What visitors may see, newest first.
    public static function published()
    {
        return static::where('published', true)->orderByDesc('date')->orderBy('title');
    }

    // Work that has everything the moving preview on the website needs.
    public static function withPreview()
    {
        return static::published()->whereNotNull(['link', 'computer_picture', 'phone_picture']);
    }

    // Can this post be shown in the preview?
    public function hasPreview(): bool
    {
        return $this->link && $this->computer_picture && $this->phone_picture;
    }

    // The first screen of the website. "shop-computer.webp" has a small, fast
    // version called "shop-pc.webp"; without one, the long picture is used.
    public function firstScreen(string $device): string
    {
        $long = $this->{"{$device}_picture"};
        $small = str_replace("-$device.webp", $device === 'phone' ? '-ph.webp' : '-pc.webp', $long);

        return file_exists(public_path($small)) ? $small : $long;
    }

    // Turns the Markdown you write into HTML. Any HTML typed in the text is removed.
    public function html(): HtmlString
    {
        return new HtmlString(Str::markdown($this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]));
    }
}
