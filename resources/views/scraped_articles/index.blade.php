<x-app-layout>
    @php
        $articles->withQueryString();

        $platformColors = [
            'YouTube'   => '#ef4444',
            'Instagram' => '#ec4899',
            'Telegram'  => '#22d3ee',
        ];

        // Kata kunci pencarian -> disorot di judul & ringkasan
        $terms = collect(preg_split('/\s+/', trim((string) request('search'))))
            ->filter(fn ($t) => mb_strlen($t) >= 2)
            ->map(fn ($t) => preg_quote(e($t), '/'))
            ->values();

        $hl = function ($text) use ($terms) {
            $safe = e((string) $text);
            if ($terms->isEmpty()) {
                return $safe;
            }
            return preg_replace('/(' . $terms->implode('|') . ')/iu', '<mark>$1</mark>', $safe);
        };

        $isNewsOnly = request('source_type') === 'news';
    @endphp

    <style>
        .ci { --card:#0f1a2e; --line:#1e2b45; --muted:#8a9bb8; --text:#e6edf7; --teal:#2dd4bf;
              max-width:920px; margin:0 auto; padding:28px 16px 48px; color:var(--text); font-size:14px; }
        .ci * { box-sizing:border-box; }

        .ci-head h1 { margin:0; font-size:22px; font-weight:700; letter-spacing:-.01em; }
        .ci-head h1 span { color:var(--teal); }
        .ci-head p { margin:4px 0 0; color:var(--muted); font-size:13px; }

        /* Filter */
        .ci-bar { display:flex; flex-wrap:wrap; align-items:stretch; margin:20px 0 12px;
                  background:var(--card); border:1px solid var(--line); border-radius:12px; overflow:hidden; }
        .ci-bar .f { flex:1 1 140px; min-width:0; border-right:1px solid var(--line); position:relative; }
        .ci-bar .f.grow { flex:2 1 220px; }
        .ci-bar input, .ci-bar select, .ci-sort select {
            width:100%; height:42px; padding:0 12px; border:0; outline:0; border-radius:0;
            background:transparent !important; color:var(--text) !important; -webkit-text-fill-color:var(--text);
            font-size:13px; color-scheme:dark; box-shadow:none !important; }
        .ci-bar input::placeholder { color:#5d6f8f; -webkit-text-fill-color:#5d6f8f; }
        .ci-bar select, .ci-sort select { cursor:pointer; }
        .ci-bar select option, .ci-sort select option { background:#0f1a2e; color:#e6edf7; }
        .ci-bar .f:focus-within { background:rgba(45,212,191,.06); }
        .ci-bar select:disabled { opacity:.35; cursor:not-allowed; }
        .ci-bar .kbd { position:absolute; right:10px; top:50%; transform:translateY(-50%); font-size:11px; color:#5d6f8f;
                       border:1px solid var(--line); border-radius:5px; padding:1px 6px; pointer-events:none; }
        .ci-bar .f:focus-within .kbd { display:none; }
        .ci-bar button { flex:0 0 auto; border:0; background:var(--teal); color:#042f2a; font-weight:700;
                         font-size:13px; padding:0 20px; min-height:42px; cursor:pointer; }
        .ci-bar button:hover { background:#5eead4; }
        .ci-bar .reset { display:flex; align-items:center; padding:0 14px; color:var(--muted); text-decoration:none; font-size:13px; }
        .ci-bar .reset:hover { color:var(--text); background:rgba(255,255,255,.04); }

        .ci-meta { display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap; margin:0 2px 10px;
                   color:var(--muted); font-size:12px; }
        .ci-meta b { color:var(--text); }
        .ci-sort select { width:auto; height:28px; padding:0 6px; font-size:12px; color:var(--muted) !important;
                          -webkit-text-fill-color:var(--muted); border:1px solid var(--line); border-radius:6px; }

        /* Daftar */
        .ci-list { display:flex; flex-direction:column; gap:8px; }
        .ci-item { position:relative; display:flex; gap:14px; align-items:flex-start;
                   background:var(--card); border:1px solid var(--line); border-radius:10px;
                   padding:12px 14px 12px 18px; transition:border-color .15s, transform .15s; }
        .ci-item::before { content:""; position:absolute; left:0; top:10px; bottom:10px; width:3px; border-radius:0 3px 3px 0;
                           background:var(--c, var(--teal)); }
        .ci-item:hover { border-color:rgba(45,212,191,.45); transform:translateX(2px); }
        .ci-body { flex:1 1 0; min-width:0; }

        .ci-item.video .ci-body { display:flex; flex-direction:column; }
        .ci-item.video .ci-title { order:1; margin-top:0; font-size:16px;
                                   display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .ci-item.video .ci-top { order:2; margin-top:8px; text-transform:none; letter-spacing:0; font-size:12.5px; }
        .ci-item.video .ci-tags { order:3; }
        .ci-item.video .ci-ex { order:4; -webkit-line-clamp:1; }
        .ci-item.video .ci-foot { order:5; margin-top:6px; justify-content:space-between; }
        .ci-title a { color:inherit; text-decoration:none; }
        .ci-title a:hover { color:var(--teal); }

        .ci-thumb { position:relative; flex:0 0 184px; width:184px; aspect-ratio:16/9; border-radius:10px; overflow:hidden;
                    background:#0b1220; border:1px solid var(--line); display:block; }
        .ci-thumb img { width:100%; height:100%; object-fit:cover; display:block; transition:transform .25s; }
        .ci-item:hover .ci-thumb img { transform:scale(1.05); }
        .ci-thumb .play { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; }
        .ci-thumb .play i { width:36px; height:36px; border-radius:50%; background:rgba(0,0,0,.62); display:flex; align-items:center; justify-content:center; }
        .ci-thumb .play i::after { content:""; margin-left:2px; border-left:8px solid #fff; border-top:5px solid transparent; border-bottom:5px solid transparent; }

        .ci-top { display:flex; flex-wrap:wrap; align-items:center; gap:6px 10px; font-size:11px; color:var(--muted);
                  text-transform:uppercase; letter-spacing:.06em; }
        .ci-top .pf { color:var(--c, var(--teal)); font-weight:700; }
        .ci-top .dot { width:3px; height:3px; border-radius:50%; background:#3a4a69; }

        .ci-title { margin:6px 0 0; font-size:15px; font-weight:600; line-height:1.35; color:var(--text); }
        .ci-tags { margin-top:4px; font-size:12px; color:#5f8f9c; }
        .ci-tags span { margin-right:8px; }
        .ci-ex { margin:6px 0 0; color:#b6c3d9; font-size:13px; line-height:1.5;
                 display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .ci mark { background:rgba(45,212,191,.22); color:#99f6e4; padding:0 2px; border-radius:3px; }

        .ci-foot { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:8px;
                   font-size:12px; color:var(--muted); }
        .ci-foot time { cursor:help; }
        .ci-foot a { color:var(--teal); text-decoration:none; font-weight:600; }
        .ci-foot a:hover { text-decoration:underline; }

        .ci-empty { text-align:center; padding:40px 16px; border:1px dashed var(--line); border-radius:10px; color:var(--muted); }

        /* Pagination */
        .ci-pg { display:flex; flex-wrap:wrap; justify-content:center; gap:4px; margin-top:22px; }
        .ci-pg a, .ci-pg span { min-width:34px; height:34px; padding:0 10px; display:inline-flex; align-items:center; justify-content:center;
                                border-radius:8px; border:1px solid var(--line); background:var(--card);
                                color:var(--text); text-decoration:none; font-size:13px; }
        .ci-pg a:hover { border-color:var(--teal); color:var(--teal); }
        .ci-pg .on { background:var(--teal); border-color:var(--teal); color:#042f2a; font-weight:700; }
        .ci-pg .off { color:#4a5a78; background:transparent; }
        .ci-pg .gap { border:0; background:transparent; color:#4a5a78; min-width:16px; padding:0; }
        .ci-range { text-align:center; margin-top:10px; font-size:12px; color:#5d6f8f; }

        @media (max-width: 560px) {
            .ci-item { flex-direction:column; gap:10px; }
            .ci-thumb { flex:none; width:100%; }
        }
    </style>

    <div class="ci">

        <div class="ci-head">
            <h1>Radar <span>Warga</span></h1>
            <p>Pusat pemantauan berita dan media sosial Bandung Raya</p>
        </div>

        {{-- Filter (dropdown otomatis memuat ulang hasil) --}}
        <form id="ci-form" method="GET" action="{{ route('scraped-articles.index') }}" class="ci-bar">
            <div class="f grow">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berita atau isu..." autocomplete="off">
                <span class="kbd">/</span>
            </div>

            <div class="f">
                <select name="source_type">
                    <option value="">Semua Sumber</option>
                    <option value="news" @selected(request('source_type') == 'news')>Portal Berita</option>
                    <option value="social_media" @selected(request('source_type') == 'social_media')>Media Sosial</option>
                </select>
            </div>

            <div class="f">
                <select name="platform" @disabled($isNewsOnly) title="{{ $isNewsOnly ? 'Platform hanya untuk Media Sosial' : '' }}">
                    <option value="">Semua Platform</option>
                    <option value="YouTube" @selected(request('platform') == 'YouTube')>YouTube</option>
                    <option value="Instagram" @selected(request('platform') == 'Instagram')>Instagram</option>
                    <option value="Telegram" @selected(request('platform') == 'Telegram')>Telegram</option>
                </select>
            </div>

            <div class="f">
                <select name="region">
                    <option value="">Semua Wilayah</option>
                    @foreach (['Kota Bandung', 'Kabupaten Bandung', 'Kabupaten Bandung Barat', 'Kota Cimahi'] as $region)
                        <option value="{{ $region }}" @selected(request('region') == $region)>{{ $region }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit">Cari</button>
            <a href="{{ route('scraped-articles.index') }}" class="reset">Reset</a>
        </form>

        <div class="ci-meta">
            <span><b>{{ number_format($articles->total()) }}</b> informasi ditemukan · halaman {{ $articles->currentPage() }}/{{ $articles->lastPage() }}</span>

            <label class="ci-sort">
                <select name="sort" form="ci-form" aria-label="Urutkan">
                    <option value="newest" @selected(request('sort', 'newest') !== 'oldest')>Terbaru dulu</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>Terlama dulu</option>
                </select>
            </label>
        </div>

        {{-- Daftar --}}
        <div class="ci-list">
            @forelse ($articles as $article)
                @php
                    $isSocial = $article->source_type === 'social_media';
                    $color = $platformColors[$article->platform] ?? ($isSocial ? '#3b82f6' : '#2dd4bf');

                    preg_match_all('/#[\p{L}\p{N}_]+/u', (string) $article->title, $m);
                    $hashtags = array_slice(array_unique($m[0]), 0, 4);
                    $cleanTitle = trim(preg_replace('/\s+/', ' ', preg_replace('/#[\p{L}\p{N}_]+/u', '', (string) $article->title)));
                    if ($cleanTitle === '') { $cleanTitle = (string) $article->title; }

                    $label = $article->platform ?: ($article->source_name ?: ($isSocial ? 'Media Sosial' : 'Portal Berita'));
                    $showSource = $article->platform && $article->source_name && strcasecmp($article->source_name, $article->platform) !== 0;

                    // Thumbnail YouTube diambil dari ID video di URL
                   $thumb = $article->image_url;
                    if (preg_match('~(?:youtube\.com/(?:watch\?(?:[^#]*&)?v=|shorts/|embed/|live/)|youtu\.be/)([\w-]{11})~i', (string) $article->url, $yt)) {
                        $thumb = 'https://i.ytimg.com/vi/' . $yt[1] . '/mqdefault.jpg';
                    }

                    // Hapus ->timezone(...) jika waktu di database sudah WIB
                    $publishedAt = $article->published_at?->copy()->timezone('Asia/Jakarta')->locale('id');
                    $fullDate = $publishedAt?->translatedFormat('d M Y, H:i') . ' WIB';
                    $timeText = $publishedAt
                        ? ($publishedAt->diffInDays(now()) <= 7 ? $publishedAt->diffForHumans() : $publishedAt->translatedFormat('d M Y'))
                        : 'Tanggal tidak tersedia';
                @endphp

                <article class="ci-item {{ $thumb ? 'video' : '' }}" style="--c: {{ $color }}">
                    @if ($thumb)
                        <a class="ci-thumb" href="{{ $article->url }}" target="_blank" rel="noopener noreferrer" tabindex="-1" aria-hidden="true">
                            <img src="{{ $thumb }}" alt="" loading="lazy" referrerpolicy="no-referrer"
                                 onerror="this.closest('.ci-thumb').style.display='none'">
                            @if ($thumb && ($article->content_type === 'video' || $article->platform === 'YouTube'))
    <span class="play"><i></i></span>
@endif
                        </a>
                    @endif

                    <div class="ci-body">
                        <div class="ci-top">
                            <span class="pf">{{ $label }}</span>
                            @if ($showSource)
                                <span class="dot"></span><span>{{ $article->source_name }}</span>
                            @endif
                            <span class="dot"></span>
                            <span>{{ $article->matched_region ?? 'Wilayah belum diketahui' }}</span>
                        </div>

                        <h2 class="ci-title"><a href="{{ $article->url }}" target="_blank" rel="noopener noreferrer">{!! $hl($cleanTitle) !!}</a></h2>

                        @if (count($hashtags))
                            <div class="ci-tags">
                                @foreach ($hashtags as $tag)<span>{{ $tag }}</span>@endforeach
                            </div>
                        @endif

                        @if (filled($article->excerpt))
                            <p class="ci-ex">{!! $hl($article->excerpt) !!}</p>
                        @endif

                        <div class="ci-foot">
                            @if ($publishedAt)
                                <time datetime="{{ $publishedAt->toIso8601String() }}" title="{{ $fullDate }}">{{ $timeText }}</time>
                            @else
                                <span>{{ $timeText }}</span>
                            @endif
                            <a href="{{ $article->url }}" target="_blank" rel="noopener noreferrer">Lihat sumber →</a>
                        </div>
                    </div>

                </article>
            @empty
                <div class="ci-empty">Belum ada informasi yang ditemukan.</div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($articles->lastPage() > 1)
            @php
                $cur = $articles->currentPage();
                $last = $articles->lastPage();
                $start = max(1, $cur - 2);
                $end = min($last, $cur + 2);
            @endphp

            <nav class="ci-pg" aria-label="Pagination">
                @if ($articles->onFirstPage())
                    <span class="off">←</span>
                @else
                    <a href="{{ $articles->previousPageUrl() }}">←</a>
                @endif

                @if ($start > 1)
                    <a href="{{ $articles->url(1) }}">1</a>
                    @if ($start > 2)<span class="gap">…</span>@endif
                @endif

                @for ($p = $start; $p <= $end; $p++)
                    @if ($p == $cur)
                        <span class="on" aria-current="page">{{ $p }}</span>
                    @else
                        <a href="{{ $articles->url($p) }}">{{ $p }}</a>
                    @endif
                @endfor

                @if ($end < $last)
                    @if ($end < $last - 1)<span class="gap">…</span>@endif
                    <a href="{{ $articles->url($last) }}">{{ $last }}</a>
                @endif

                @if ($articles->hasMorePages())
                    <a href="{{ $articles->nextPageUrl() }}">→</a>
                @else
                    <span class="off">→</span>
                @endif
            </nav>

            <p class="ci-range">
                Menampilkan {{ $articles->firstItem() }}–{{ $articles->lastItem() }} dari {{ number_format($articles->total()) }}
            </p>
        @endif

    </div>

    <script>
        (function () {
            var form = document.getElementById('ci-form');
            if (!form) return;

            var source = form.querySelector('[name="source_type"]');
            var platform = form.querySelector('[name="platform"]');
            var search = form.querySelector('[name="search"]');
            var sort = document.querySelector('[name="sort"]');

            // Platform hanya relevan untuk Media Sosial
            function syncPlatform() {
                var newsOnly = source.value === 'news';
                platform.disabled = newsOnly;
                if (newsOnly) platform.value = '';
            }
            syncPlatform();

            source.addEventListener('change', function () { syncPlatform(); form.submit(); });
            platform.addEventListener('change', function () { form.submit(); });
            form.querySelector('[name="region"]').addEventListener('change', function () { form.submit(); });
            if (sort) sort.addEventListener('change', function () { form.submit(); });

            // Tekan "/" untuk langsung mengetik pencarian
            document.addEventListener('keydown', function (e) {
                var tag = (e.target.tagName || '').toLowerCase();
                if (e.key === '/' && tag !== 'input' && tag !== 'select' && tag !== 'textarea') {
                    e.preventDefault();
                    search.focus();
                }
            });
        })();
    </script>
</x-app-layout>