<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use RuntimeException;

// Saves every public page as a plain file, so Cloudflare can show the website for free.
// Drafts, the login page and the dashboard are never saved.
class SaveWebsite extends Command
{
    // The fake number that goes in the public files. Cloudflare swaps it for the real one.
    private const FAKE_NUMBER = '2340000000000';

    protected $signature = 'site:save';

    protected $description = 'Save the website as files for the internet';

    public function handle(): int
    {
        // Forget the old copies of the pages, so the newest design is saved.
        $this->callSilently('view:clear');

        $realNumber = (string) config('scalar.whatsapp');
        config(['scalar.whatsapp' => self::FAKE_NUMBER, 'session.driver' => 'array']);

        try {
            $files = $this->pages() + $this->publicFiles();
            $files += $this->uploadedPictures($files);
            $this->checkLinks($files);
            $this->checkPrivate($files, $realNumber);
        } catch (RuntimeException $problem) {
            $this->error($problem->getMessage());
            $this->line('Nothing was changed. Fix this first, then run the command again.');

            return self::FAILURE;
        }

        $changed = $this->write($files);

        // The dashboard stops saying that changes are waiting.
        Cache::forget('website-changed');

        if ($changed === 0) {
            $this->info('Everything was already up to date. There is nothing to commit.');

            return self::SUCCESS;
        }

        $this->info("Saved. $changed ".Str::plural('file', $changed).' changed in live/website.');
        $this->line('To update '.config('scalar.site').': commit and sync. Cloudflare does the rest in a minute or two.');

        return self::SUCCESS;
    }

    // The pages, as "file name" => "what is inside".
    private function pages(): array
    {
        $files = [
            'index.html' => $this->page('/'),
            '404.html' => $this->page('/404', 404),
            'sitemap.xml' => $this->page('/sitemap.xml'),
        ];

        foreach (['services', 'work', 'about'] as $page) {
            $files["$page/index.html"] = $this->page("/$page");
        }

        foreach (Post::published()->pluck('slug') as $slug) {
            $files["work/$slug/index.html"] = $this->page("/work/$slug");
        }

        return $files;
    }

    // Opens a page the way a visitor would, but without a browser.
    private function page(string $path, int $expected = 200): string
    {
        // Windows sometimes refuses a file for a moment ("Access is denied"),
        // so a page that fails gets a few more tries.
        for ($try = 1; $try <= 5; $try++) {
            $response = app(Kernel::class)->handle(Request::create(config('scalar.site').$path));

            if ($response->getStatusCode() < 500) {
                break;
            }

            Sleep::for(300)->milliseconds();
        }

        if ($response->getStatusCode() !== $expected) {
            throw new RuntimeException("The page $path has a mistake in it. Open it in your browser to see what is wrong.");
        }

        // /services becomes /services/, the address that Google and old links already use.
        return preg_replace(
            '~((?:href|content)="(?:'.preg_quote(config('scalar.site')).')?/[a-z0-9/-]*[a-z0-9-])(?=["#])|(<loc>https://[^/<]+/[a-z0-9/-]*[a-z0-9-])(?=</loc>)~',
            '$1$2/',
            $response->getContent(),
        );
    }

    // The design, the font and the pictures that came with the website.
    private function publicFiles(): array
    {
        $files = [];

        foreach (['robots.txt', 'icon.svg', 'apple-icon.png', 'css/site.css', 'js/site.js', 'js/preview.js', 'js/slides.js'] as $name) {
            $files[$name] = File::get(public_path($name));
        }

        // "westlux" is the small copy of the Westlux store that opens in the preview.
        foreach (array_filter(['fonts', 'images', 'westlux'], fn ($name) => is_dir(public_path($name))) as $folder) {
            foreach (File::allFiles(public_path($folder)) as $file) {
                $name = str_replace('\\', '/', $file->getRelativePathname());
                $files["$folder/$name"] = $file->getContents();
            }
        }

        return $files;
    }

    // Only the uploaded pictures that a saved page really shows.
    private function uploadedPictures(array $files): array
    {
        $pictures = [];

        foreach ($this->links($files) as [$page, $link]) {
            $name = substr($link, strlen('storage/'));

            if (str_starts_with($link, 'storage/') && Storage::disk('public')->exists($name)) {
                $pictures[$link] = Storage::disk('public')->get($name);
            }
        }

        return $pictures;
    }

    private function checkLinks(array $files): void
    {
        foreach ($this->links($files) as [$page, $link]) {
            $asPage = trim("$link/index.html", '/');

            if (! isset($files[$link]) && ! isset($files[$asPage])) {
                throw new RuntimeException("$page links to /$link, but that page or picture is missing or still a draft.");
            }
        }
    }

    // GitHub is public, so stop if something private is in the files.
    private function checkPrivate(array $files, string $realNumber): void
    {
        $number = substr(preg_replace('/\D/', '', $realNumber), -10);

        foreach ($files as $name => $text) {
            if (! preg_match('/\.(html|xml|txt|css|js)$/', $name)) {
                continue;
            }

            if (strlen($number) === 10 && $number !== substr(self::FAKE_NUMBER, -10)
                && preg_match('/'.implode('[\s.()-]*', str_split($number)).'/', $text)) {
                throw new RuntimeException("Your real WhatsApp number is written in $name. Take it out of the text, because GitHub is public.");
            }

            if (preg_match('~127\.0\.0\.1|localhost|scalar[a-z-]*\.test~', $text)) {
                throw new RuntimeException("$name has a link that only works on your computer. Use an address that starts with / or https:// instead.");
            }
        }
    }

    // Every link and picture on our own website, as [page, path].
    private function links(array $files): array
    {
        $links = [];

        foreach ($files as $page => $html) {
            if (str_ends_with($page, '.html')) {
                preg_match_all('~(?:href|src|content)="(?:'.preg_quote(config('scalar.site')).')?/(?!/)([^"#?]*)~', $html, $found);

                foreach ($found[1] as $link) {
                    $links[] = [$page, rtrim(rawurldecode(html_entity_decode($link)), '/')];
                }
            }
        }

        return $links;
    }

    // Writes what is new, and removes what is no longer on the website.
    private function write(array $files): int
    {
        $folder = config('scalar.save_to');
        $changed = 0;
        File::ensureDirectoryExists($folder);

        foreach ($files as $name => $text) {
            $path = "$folder/$name";

            if (! File::exists($path) || File::get($path) !== $text) {
                File::ensureDirectoryExists(dirname($path));

                if (File::put($path, $text) === false) {
                    throw new RuntimeException("Could not write $path.");
                }

                $changed++;
            }
        }

        foreach (File::allFiles($folder, true) as $file) {
            if (! isset($files[str_replace('\\', '/', $file->getRelativePathname())])) {
                File::delete($file->getPathname());
                $changed++;
            }
        }

        return $changed;
    }
}
