<?php

namespace App\Http\Controllers;

use App\Models\Fellowship;
use App\Models\Page;
use App\Models\PageTranslation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PageController extends Controller
{
    /**
     * Kartu beranda untuk laporan statis yang bukan artikel CMS.
     *
     * Off Track adalah halaman statis (resources/views/off-track*.blade.php),
     * jadi tidak punya baris di tabel pages. Supaya tetap muncul di deretan
     * kartu beranda, ia diwakili model Page yang tidak disimpan: kartunya
     * dirender oleh komponen yang sama, dan tautannya (/{locale}/expose/off-track)
     * jatuh ke rute statis yang didaftarkan sebelum catch-all artikel.
     *
     * @return Collection<int, Page>
     */
    private function staticCards(string $locale): Collection
    {
        $isId = $locale === 'id';

        $offTrack = (new Page)->forceFill([
            'slug' => 'off-track',
            'page_type' => 'expose',
            'status' => 'active',
            'published_at' => '2026-11-30 12:01:00',
            // Bukan berkas di storage/, jadi kartu memakai URL ini apa adanya.
            'card_image_url' => asset('mockups/off-track/assets/img/earthsight-offtrack-og-id.jpg'),
        ]);
        $offTrack->setRelation('translations', collect([
            (new PageTranslation)->forceFill([
                'locale' => $locale,
                'title' => $isId
                    ? 'OFF TRACK: Industri kendaraan rekreasi Amerika masih memicu deforestasi'
                    : 'OFF TRACK: American RV makers still driving deforestation in Borneo',
                'excerpt' => $isId
                    ? 'Kayu lapis meranti yang diekspor ke Amerika Serikat sejumlah besar bersumber dari atau terhubung pada area-area pembabatan hutan alam di Kalimantan. SVLK tak semestinya diberikan pada produk kayu yang bersumber dari atau terkait dengan deforestasi.'
                    : 'New investigation reveals depth of recreational vehicle industry’s ties to deforestation in Borneo, as well as links to illegal logging. Pressure mounts on industry as eight members of Congress call on RV makers to cut deforestation-linked wood from their supply chains.',
            ]),
        ]));

        return collect([$offTrack]);
    }

    public function loadMoreArticles(Request $request)
    {
        $offset = (int) $request->input('offset', 0);
        $limit = (int) $request->input('limit', 6);
        $locale = app()->getLocale();

        $pages = Page::with(['translations' => function ($q) use ($locale) {
            $q->where('locale', $locale);
        }])
            ->where('page_type', 'expose')
            ->where('status', 'active')
            ->orderBy('published_at', 'desc')
            ->skip($offset)
            ->take($limit)
            ->get();

        if ($pages->isEmpty()) {
            return response('');
        }

        return view('front.components.card-items', [
            'pages' => $pages,
        ])->render();
    }

    public function indexUser(Request $request, $locale)
    {
        $locale = app()->getLocale();
        $search = $request->input('search');
        $pages = Page::with(['translations' => function ($q) use ($locale) {
            $q->where('locale', $locale);
        }])
            ->when($search, function ($query, $search) use ($locale) {
                $query->whereHas('translations', function ($q) use ($locale, $search) {
                    $q->where('locale', $locale)
                        ->where(function ($q2) use ($search) {
                            $q2->where('title', 'like', "%{$search}%")
                                ->orWhere('content', 'like', "%{$search}%")
                                ->orWhere('content_blocks', 'like', "%{$search}%");
                        });
                });
            })
            ->where('page_type', 'expose')
            ->where('status', 'active')
            ->orderBy('published_at', 'desc')
            ->take(12) // batasi awal supaya halaman pertama tidak berat
            ->get();

        // Laporan statis ikut diurutkan menurut tanggal terbit seperti artikel
        // lain. Jumlah yang lolos ke 12 kartu pertama dikirim ke view supaya
        // offset "muat lagi" tetap menghitung artikel CMS saja.
        $staticCardCount = 0;
        if (! $search) {
            $pages = $this->staticCards($locale)
                ->concat($pages)
                ->sortByDesc(fn ($page) => Carbon::parse($page->published_at)->getTimestamp())
                ->take(12)
                ->values();
            $staticCardCount = $pages->filter(fn ($page) => ! $page->exists)->count();
        }

        $fellowship = Fellowship::with(['translations' => function ($q) use ($locale) {
            $q->where('locale', $locale);
        }])
            ->where('status', 'active')
            ->orderByDesc('start_date')
            ->orderByDesc('created_at')
            ->first();

        // Ambil semua page dengan type ngopini.
        // Terjemahan bahasa aktif diurutkan lebih dulu, dengan bahasa Indonesia
        // sebagai cadangan: artikel yang belum diterjemahkan tetap tampil
        // (judul Indonesia) alih-alih menggagalkan beranda.
        $ngopini = Page::with(['translations' => function ($q) use ($locale) {
            $q->whereIn('locale', [$locale, 'id'])
                ->orderByRaw('case when locale = ? then 0 else 1 end', [$locale]);
        }])
            ->where('page_type', 'ngopini')
            ->where('status', 'active')
            ->orderBy('published_at', 'desc')
            ->get();

        $meta = [
            'title' => __('Pasopati'),
            'description' => __('pasopati.id: Pasopati Project dirancang sebagai sebuah situs yang menampilkan informasi, data, dan analisis isu-isu kehutanan, persawitan, dan pertambangan. Situs ini fokus menyampaikan suara kritis pada tema-tema tersebut di atas, termasuk mengenai pelakunya dan kebijakan-kebijakan terkait.
            Pasopati Project didedikasikan untuk mencapai salah satu tujuan Auriga, yakni mengeliminir aksi-aksi destruktif terhadap sumberdaya alam. Situs ini dikelola oleh Auriga. Namun demikian ekspose-ekspose tertentu dalam situs ini dilakukan bersama jejaring.'),
            'image' => asset('img/image.png'),
            'type' => 'article',
        ];

        seo()->setLocale($locale)
            ->set('title', ['id' => $meta['title'], 'en' => $meta['title']])
            ->set('description', ['id' => $meta['description'], 'en' => $meta['description']])
            ->set('image', $meta['image'])
            ->set('type', $meta['type']);

        // Data untuk poster utama (artikel terbaru)
        $mainNgopini = $ngopini->first();

        // Data untuk list di kanan (artikel selain utama)
        $otherNgopini = $ngopini->skip(1)->take(2);

        // function untuk searc

        return view('front.home', compact('pages', 'mainNgopini', 'otherNgopini', 'search', 'fellowship', 'locale', 'staticCardCount'));
    }

    public function preview($locale = null, $page_type = null, $slug = null)
    {
        // Fallback jika $locale null (misal akses dari admin preview lama)
        if (! $locale || ! in_array($locale, ['id', 'en'])) {
            $locale = app()->getLocale() ?? config('app.locale') ?? 'id';
        }
        app()->setLocale($locale);
        $page = Page::with('translations')
            ->where('page_type', $page_type)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = $this->getRelatedArticles($page);

        $meta = $page->getSeoData($locale);

        seo()->setLocale($locale)
            ->set('title', ['id' => $meta['title'], 'en' => $meta['title']])
            ->set('description', ['id' => $meta['description'], 'en' => $meta['description']])
            ->set('image', $meta['image'])
            ->set('type', $meta['type']);

        if ($page_type === 'ngopini') {
            return view('front.page-ngopini', compact('page', 'related', 'locale'));
        } else {
            return view('front.page-expose', compact('page', 'related', 'locale'));
        }
    }

    public function indexNgopini($locale)
    {
        $locale = app()->getLocale();
        $pages = Page::with(['translations' => function ($q) use ($locale) {
            $q->where('locale', $locale);
        }])
            ->where('page_type', 'ngopini')
            ->where('status', 'active')
            ->get();

        $meta = [
            'title' => __('Pasopati'),
            'description' => __('pasopati.id: Pasopati Project dirancang sebagai sebuah situs yang menampilkan informasi, data, dan analisis isu-isu kehutanan, persawitan, dan pertambangan. Situs ini fokus menyampaikan suara kritis pada tema-tema tersebut di atas, termasuk mengenai pelakunya dan kebijakan-kebijakan terkait.
            Pasopati Project didedikasikan untuk mencapai salah satu tujuan Auriga, yakni mengeliminir aksi-aksi destruktif terhadap sumberdaya alam. Situs ini dikelola oleh Auriga. Namun demikian ekspose-ekspose tertentu dalam situs ini dilakukan bersama jejaring.'),
            'image' => asset('img/image.png'),
            'type' => 'article',
        ];

        seo()->setLocale($locale)
            ->set('title', ['id' => $meta['title'], 'en' => $meta['title']])
            ->set('description', ['id' => $meta['description'], 'en' => $meta['description']])
            ->set('image', $meta['image'])
            ->set('type', $meta['type']);

        return view('front.home-ngopini', compact('pages', 'locale'));
    }

    public function showNgopini($locale, $slug)
    {
        $locale = app()->getLocale();
        $page = Page::with('translations')
            ->where('page_type', 'ngopini')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = $this->getRelatedArticles($page);

        $meta = $page->getSeoData($locale);

        seo()->setLocale($locale)
            ->set('title', ['id' => $meta['title'], 'en' => $meta['title']])
            ->set('description', ['id' => $meta['description'], 'en' => $meta['description']])
            ->set('image', $meta['image'])
            ->set('type', $meta['type']);

        return view('front.page-ngopini', compact('page', 'related', 'locale'));
    }

    public function artikel($locale, $expose_type)
    {
        $locale = app()->getLocale();
        // pastikan expose_type jadi array
        $exposeTypes = is_array($expose_type)
            ? $expose_type
            : explode(',', $expose_type);

        $pages = Page::with(['translations' => function ($q) use ($locale) {
            $q->where('locale', $locale);
        }])
            ->where('status', 'active')
            ->where(function ($q) use ($exposeTypes) {
                foreach ($exposeTypes as $type) {
                    $q->orWhereJsonContains('expose_type', $type);
                }
            })
            ->get();

        // SEO
        $meta = [
            'title' => __('Pasopati'),
            'description' => __('pasopati.id: Pasopati Project dirancang sebagai sebuah situs yang menampilkan informasi, data, dan analisis isu-isu kehutanan, persawitan, dan pertambangan. Situs ini fokus menyampaikan suara kritis pada tema-tema tersebut di atas, termasuk mengenai pelakunya dan kebijakan-kebijakan terkait. Pasopati Project didedikasikan untuk mencapai salah satu tujuan Auriga, yakni mengeliminir aksi-aksi destruktif terhadap sumberdaya alam. Situs ini dikelola oleh Auriga. Namun demikian ekspose-ekspose tertentu dalam situs ini dilakukan bersama jejaring.'),
            'image' => asset('img/image.png'),
            'type' => 'article',
        ];

        seo()->setLocale($locale)
            ->set('title', ['id' => $meta['title'], 'en' => $meta['title']])
            ->set('description', ['id' => $meta['description'], 'en' => $meta['description']])
            ->set('image', $meta['image'])
            ->set('type', $meta['type']);

        return view('front.show-artikel', compact('pages', 'locale', 'exposeTypes'));
    }

    /**
     * Artikel terkait: utamakan yang se-topik (expose_type sama),
     * sisanya diisi artikel aktif terbaru dengan page_type yang sama.
     */
    private function getRelatedArticles(Page $page, $limit = 3)
    {
        $locale = app()->getLocale();

        $related = collect();

        $types = is_array($page->expose_type) ? $page->expose_type : [];

        if (! empty($types)) {
            $related = Page::with(['translations' => function ($q) use ($locale) {
                $q->where('locale', $locale);
            }])
                ->where('page_type', $page->page_type)
                ->where('id', '!=', $page->id)
                ->where('status', 'active')
                ->where(function ($q) use ($types) {
                    foreach ($types as $type) {
                        $q->orWhereJsonContains('expose_type', $type);
                    }
                })
                ->latest()
                ->take($limit)
                ->get();
        }

        if ($related->count() < $limit) {
            $excludedIds = $related->pluck('id')->push($page->id);

            $fill = Page::with(['translations' => function ($q) use ($locale) {
                $q->where('locale', $locale);
            }])
                ->where('page_type', $page->page_type)
                ->whereNotIn('id', $excludedIds)
                ->where('status', 'active')
                ->latest()
                ->take($limit - $related->count())
                ->get();

            $related = $related->merge($fill);
        }

        return $related;
    }
}
