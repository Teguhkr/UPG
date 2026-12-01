<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('profil.tentang'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('contact.index'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('publikasi.informasi'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('publikasi.mengenal'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('publikasi.infografis'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('publikasi.videos'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('downloads.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('faq.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('faq.cases'), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ];

        $downloadCategories = Category::where('type', 'download')
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at']);

        foreach ($downloadCategories as $cat) {
            $urls[] = [
                'loc' => route('downloads.category', $cat->slug),
                'lastmod' => optional($cat->updated_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        $articles = Article::where('is_published', true)
            ->orderByDesc('published_at')
            ->get(['slug', 'published_at', 'updated_at']);

        foreach ($articles as $article) {
            $lastmod = $article->updated_at ?? $article->published_at;
            $urls[] = [
                'loc' => route('articles.show', $article->slug),
                'lastmod' => optional($lastmod)->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8');
            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
            if (! empty($item['lastmod'])) {
                $lines[] = "    <lastmod>{$item['lastmod']}</lastmod>";
            }
            if (! empty($item['changefreq'])) {
                $lines[] = "    <changefreq>{$item['changefreq']}</changefreq>";
            }
            if (! empty($item['priority'])) {
                $lines[] = "    <priority>{$item['priority']}</priority>";
            }
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
