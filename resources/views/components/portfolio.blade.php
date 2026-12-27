@props(['projects', 'instagramDmUrl'])

@php
    $knownDimensions = [
        '/images/portfolio/fotokita-photobooth.webp' => [1440, 3892],
        '/images/portfolio/karsa-nirmala.webp' => [1440, 3902],
        '/images/portfolio/emoarc.webp' => [1440, 2864],
    ];
@endphp

<section id="portofolio" aria-labelledby="portofolio-heading" class="scroll-mt-4 py-20 sm:py-28 lg:py-32">
    <div class="mx-auto max-w-[1152px] px-5 sm:px-8">
        <div class="max-w-[54ch]">
            <h2
                id="portofolio-heading"
                data-reveal-heading
                class="text-[clamp(1.875rem,4vw,3rem)] font-extrabold leading-[1.15] tracking-[-0.02em] text-star"
            >
                Yang sudah kami kerjakan
            </h2>
            <p data-reveal-copy class="mt-4 text-base leading-[1.65] text-mist sm:text-lg">
                Cuplikan halaman penuh dari beberapa website yang sudah tayang. Gulir ke bawah untuk melihat seluruh tampilannya.
            </p>
        </div>

        @if ($projects->isNotEmpty())
            <div class="mt-12 space-y-16 lg:mt-16 lg:space-y-12">
                @foreach ($projects as $project)
                    @php
                        $shotPath = (string) ($project['screenshot_path'] ?? '');
                        $dims = $knownDimensions[$shotPath] ?? [1440, 3000];
                        $isMobileProject = ($project['category'] ?? 'web') === 'mobile';
                        $categoryLabel = $isMobileProject ? 'Aplikasi Mobile' : 'Website';
                        $demoUrl = $project['demo_url'] ?? null;
                        $demoHost = $demoUrl ? (parse_url($demoUrl, PHP_URL_HOST) ?: $project['slug']) : $project['slug'];
                        $techStack = is_array($project['tech_stack'] ?? null) ? $project['tech_stack'] : [];
                    @endphp

                    <article
                        data-project
                        class="relative lg:min-h-[200vh]"
                    >
                        <div class="lg:sticky lg:top-24 lg:flex lg:min-h-[calc(100svh-7.5rem)] lg:items-center">
                            <div class="grid w-full grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
                                <div data-reveal-frame class="lg:col-span-7">
                                    @if ($isMobileProject)
                                        <div class="portfolio-frame mx-auto max-w-[340px] rounded-[28px] p-2.5">
                                            <div class="mb-2 flex justify-center" aria-hidden="true">
                                                <span class="h-1.5 w-16 rounded-full bg-line"></span>
                                            </div>
                                            <div data-frame class="portfolio-viewport rounded-[20px] !aspect-[9/16]">
                                                <img
                                                    data-shot
                                                    src="{{ asset(ltrim($shotPath, '/')) }}"
                                                    alt="Tampilan penuh aplikasi {{ $project['title'] }}"
                                                    width="{{ $dims[0] }}"
                                                    height="{{ $dims[1] }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                    class="portfolio-shot"
                                                >
                                            </div>
                                        </div>
                                    @else
                                        <div class="portfolio-frame">
                                            <div class="flex items-center justify-between gap-3 border-b border-line bg-surface-elevated px-4 py-2.5">
                                                <div class="flex items-center gap-1.5" aria-hidden="true">
                                                    <span class="h-2.5 w-2.5 rounded-full bg-line-control/70"></span>
                                                    <span class="h-2.5 w-2.5 rounded-full bg-line-control/50"></span>
                                                    <span class="h-2.5 w-2.5 rounded-full bg-line-control/40"></span>
                                                </div>
                                                <p class="truncate text-xs font-medium text-mist">
                                                    {{ $demoHost }}
                                                </p>
                                                <span class="text-xs font-semibold tabular-nums text-koding-soft">
                                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}/{{ str_pad((string) $projects->count(), 2, '0', STR_PAD_LEFT) }}
                                                </span>
                                            </div>

                                            <div data-frame class="portfolio-viewport">
                                                <img
                                                    data-shot
                                                    src="{{ asset(ltrim($shotPath, '/')) }}"
                                                    alt="Tampilan penuh website {{ $project['title'] }}"
                                                    width="{{ $dims[0] }}"
                                                    height="{{ $dims[1] }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                    class="portfolio-shot"
                                                >
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div data-project-copy class="flex flex-col items-start lg:col-span-5">
                                    <p data-project-stagger class="text-sm font-semibold text-koding-soft">
                                        {{ $categoryLabel }} &middot; {{ $project['year'] ?? 2026 }}
                                    </p>

                                    <h3 data-project-stagger class="mt-2.5 text-2xl font-extrabold leading-[1.2] tracking-[-0.02em] text-star sm:text-[2rem]">
                                        {{ $project['title'] }}
                                    </h3>

                                    <p data-project-stagger class="mt-4 max-w-[42ch] text-base leading-[1.65] text-mist">
                                        {{ $project['summary'] }}
                                    </p>

                                    @if (count($techStack) > 0)
                                        <ul data-project-stagger class="mt-6 flex flex-wrap gap-2" aria-label="Teknologi yang digunakan pada {{ $project['title'] }}">
                                            @foreach ($techStack as $tech)
                                                <li class="rounded-md border border-line bg-surface px-2.5 py-1 text-xs font-medium text-koding-soft">
                                                    {{ $tech }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @if ($demoUrl)
                                        <a
                                            href="{{ $demoUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            data-project-stagger
                                            data-track-event="klik_portofolio_demo"
                                            data-track-label="{{ $project['title'] }}"
                                            class="mt-7 inline-flex h-11 items-center gap-2.5 rounded-full border border-line-control bg-transparent px-6 text-sm font-semibold text-star transition-colors hover:border-cyan hover:text-cyan active:scale-[0.98]"
                                        >
                                            <span>Buka demo</span>
                                            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" aria-hidden="true">
                                                <path d="M3 1H12V10M12 1L1 12" stroke="currentColor" stroke-width="1.75"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-10 rounded-2xl border border-line bg-surface p-8">
                <p class="text-base text-mist">
                    Belum ada project portofolio yang dipublikasikan. Kamu bisa meminta contoh karya terbaru langsung lewat DM Instagram.
                </p>
                <a
                    href="{{ $instagramDmUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-5 inline-flex h-11 items-center rounded-full bg-koding px-5 text-sm font-semibold text-white hover:bg-koding-hover"
                >
                    Minta contoh karya via DM
                </a>
            </div>
        @endif
    </div>
</section>
