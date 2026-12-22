<?php

namespace App\Http\Controllers;

use App\Models\ScrapedArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScrapedArticleController extends Controller
{
    public function index(Request $request)
    {
        // Urutan dari dropdown: "oldest" = terlama, selain itu terbaru
        $direction = $request->query('sort') === 'oldest' ? 'asc' : 'desc';

        $articles = ScrapedArticle::query()

            // Filter wilayah
            ->when($request->filled('region'), function ($query) use ($request) {
                $query->where('matched_region', $request->region);
            })

            // Filter jenis sumber
            ->when($request->filled('source_type'), function ($query) use ($request) {
                $query->where('source_type', $request->source_type);
            })

            // Filter platform
            ->when($request->filled('platform'), function ($query) use ($request) {
                $query->where('platform', $request->platform);
            })

            // Pencarian informasi
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%")
                      ->orWhere('raw_content', 'like', "%{$search}%");
                });
            })

            // Data tanpa tanggal ditaruh paling bawah
            ->orderByRaw('published_at IS NULL')
            ->orderBy('published_at', $direction)
            ->paginate(5)
            ->withQueryString();

        return view('scraped_articles.index', compact('articles'));
    }

    // Menyimpan postingan Instagram dan Facebook secara manual
    public function storeSocialPost(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|in:Instagram,Facebook',
            'url' => 'required|url|max:2048',
            'content' => 'required|string|max:10000',
            'author_name' => 'nullable|string|max:255',
            'matched_region' => 'required|in:Kota Bandung,Kabupaten Bandung,Kabupaten Bandung Barat,Kota Cimahi',
            'published_at' => 'nullable|date',
        ]);

        // Memastikan tautan sesuai dengan platform
        $host = strtolower(parse_url($validated['url'], PHP_URL_HOST) ?? '');

        $validDomain = false;

        if ($validated['platform'] === 'Instagram') {
            $validDomain = $host === 'instagram.com'
                || str_ends_with($host, '.instagram.com');
        }

        if ($validated['platform'] === 'Facebook') {
            $validDomain = $host === 'facebook.com'
                || str_ends_with($host, '.facebook.com')
                || $host === 'fb.watch'
                || str_ends_with($host, '.fb.watch');
        }

        if (!$validDomain) {
            return back()
                ->withErrors(['url' => 'Tautan tidak sesuai dengan platform yang dipilih.'])
                ->withInput();
        }

        $urlHash = hash('sha256', $validated['url']);

        // Mencegah tautan yang sama disimpan dua kali
        if (ScrapedArticle::where('url_hash', $urlHash)->exists()) {
            return back()
                ->withErrors(['url' => 'Postingan dengan tautan tersebut sudah pernah disimpan.'])
                ->withInput();
        }

        $content = $validated['content'];

        ScrapedArticle::create([
            'source_name' => $validated['platform'],
            'source_type' => 'social_media',
            'platform' => $validated['platform'],
            'author_name' => $validated['author_name'] ?? null,
            'content_type' => 'post',
            'title' => Str::limit($content, 120),
            'excerpt' => Str::limit($content, 250),
            'raw_content' => $content,
            'url' => $validated['url'],
            'url_hash' => $urlHash,
            'matched_region' => $validated['matched_region'],
            'published_at' => $validated['published_at'] ?? now(),
            'fetched_at' => now(),
        ]);

        return redirect()
            ->route('scraped-articles.index')
            ->with('success', 'Postingan berhasil ditambahkan!');
    }
}