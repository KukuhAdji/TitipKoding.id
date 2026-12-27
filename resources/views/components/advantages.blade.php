@props(['advantages', 'startingPrice', 'startingPriceLabel', 'instagramDmUrl'])

@php
    $featured = $advantages->first();
    $others = $advantages->slice(1)->values();
@endphp

<section id="kenapa" aria-labelledby="kenapa-heading" class="scroll-mt-4 py-20 sm:py-28 lg:py-32">
    <div class="mx-auto max-w-[1152px] px-5 sm:px-8">
        <div class="max-w-[54ch]">
            <h2
                id="kenapa-heading"
                data-reveal-heading
                class="text-[clamp(1.875rem,4vw,3rem)] font-extrabold leading-[1.15] tracking-[-0.02em] text-star"
            >
                Kenapa harus TitipKoding.id?
            </h2>
            <p data-reveal-copy class="mt-4 text-base leading-[1.65] text-mist sm:text-lg">
                Alur kerja terbuka sejak awal, biaya terukur, dan hasil kode yang bisa kamu pahami sendiri.
            </p>
        </div>

        @if ($featured)
            <div class="mt-10 grid grid-cols-1 gap-5 lg:mt-14 lg:grid-cols-12 lg:gap-6">
                <article data-reveal-card="price" class="advantage-card flex flex-col justify-between rounded-2xl p-7 sm:p-9 lg:col-span-5">
                    <div>
                        <p class="text-sm font-medium text-mist">Mulai dari</p>
                        <p
                            data-price-counter
                            data-target="{{ $startingPrice }}"
                            class="mt-2 text-[clamp(2.5rem,5vw,3.75rem)] font-extrabold leading-[1.05] tracking-[-0.03em] text-cyan tabular-nums"
                        >
                            {{ $startingPriceLabel }}
                        </p>
                        <div data-reveal-rule class="mt-6 h-1 w-12 rounded-sm bg-koding" aria-hidden="true"></div>
                        <h3 class="mt-6 text-[1.375rem] font-bold leading-[1.3] text-star">
                            {{ $featured['title'] }}
                        </h3>
                        <p class="mt-3 max-w-[44ch] text-base leading-[1.65] text-mist">
                            {{ $featured['description'] }}
                        </p>
                    </div>

                    <div class="mt-8 border-t border-line pt-5">
                        <p class="text-sm leading-[1.55] text-mist">
                            Estimasi biaya dan tenggat selalu disepakati sebelum pengerjaan dimulai.
                        </p>
                    </div>
                </article>

                <div class="flex flex-col gap-5 lg:col-span-7">
                    @foreach ($others as $index => $item)
                        <article data-reveal-card="stack" class="advantage-card flex flex-1 flex-col justify-center rounded-2xl p-6 sm:p-7">
                            <div class="flex items-baseline gap-4 sm:gap-5">
                                <span class="shrink-0 text-sm font-bold tabular-nums text-koding-soft">
                                    {{ str_pad((string) ($index + 2), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-[1.25rem] font-bold leading-[1.3] text-star sm:text-[1.375rem]">
                                        {{ $item['title'] }}
                                    </h3>
                                    <p class="mt-2 max-w-[56ch] text-base leading-[1.65] text-mist">
                                        {{ $item['description'] }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @else
            <div class="mt-10 rounded-2xl border border-line bg-surface p-8">
                <p class="text-base text-mist">
                    Daftar keunggulan belum tersedia di database. Kamu bisa langsung menanyakan detail layanan lewat DM Instagram.
                </p>
                <a
                    href="{{ $instagramDmUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-5 inline-flex h-11 items-center rounded-full bg-koding px-5 text-sm font-semibold text-white hover:bg-koding-hover"
                >
                    Tanya via DM Instagram
                </a>
            </div>
        @endif
    </div>
</section>
