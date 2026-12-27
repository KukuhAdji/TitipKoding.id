@props([
    'startingPriceLabel',
    'instagramHandle',
    'instagramDmUrl',
    'instagramProfileUrl',
    'whatsappNumber' => null,
    'responseHours' => '',
    'orderSteps' => [],
])

<section id="kontak" aria-labelledby="kontak-heading" class="scroll-mt-4 py-20 sm:py-28 lg:py-32">
    <div class="mx-auto max-w-[1152px] px-5 sm:px-8">
        <div class="max-w-[54ch]">
            <h2
                id="kontak-heading"
                data-reveal-heading
                class="text-[clamp(1.875rem,4vw,3rem)] font-extrabold leading-[1.15] tracking-[-0.02em] text-star"
            >
                Mau order? Ngobrol dulu
            </h2>
            <p data-reveal-copy class="mt-4 text-base leading-[1.65] text-mist sm:text-lg">
                Ceritakan kebutuhan tugas atau websitemu lewat DM Instagram. Kami bantu estimasi biaya dan tenggatnya sebelum kamu memutuskan.
            </p>
        </div>

        <div data-reveal-contact class="glass-contact-panel mt-10 rounded-2xl border border-line-control/70 p-7 sm:p-10 lg:mt-14">
            <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-[1fr_1px_1.2fr] md:gap-10">
                <div data-contact-stagger>
                    <p class="text-sm font-medium text-mist">Harga mulai dari</p>
                    <p class="mt-2 text-[clamp(2.5rem,5vw,3.75rem)] font-extrabold leading-[1.04] tracking-[-0.03em] text-cyan tabular-nums">
                        {{ $startingPriceLabel }}
                    </p>
                    <p class="mt-3 max-w-[36ch] text-sm leading-[1.6] text-mist">
                        Menyesuaikan ruang lingkup fitur, tingkat kesulitan, dan tenggat waktu yang kamu butuhkan.
                    </p>
                    @if (trim((string) $responseHours) !== '')
                        <p class="mt-3 text-sm font-medium text-koding-soft">
                            Jam respons: {{ $responseHours }}
                        </p>
                    @endif
                </div>

                <div class="hidden h-32 w-px bg-line md:block" aria-hidden="true"></div>
                <div class="h-px w-full bg-line md:hidden" aria-hidden="true"></div>

                <div data-contact-stagger>
                    <p class="text-sm font-medium text-mist">Konsultasi &amp; pemesanan</p>
                    <p class="mt-2 text-xl font-bold tracking-[-0.015em] text-star sm:text-2xl">
                        DM Instagram {{ $instagramHandle }}
                    </p>
                    <p class="mt-2 max-w-[44ch] text-sm leading-[1.6] text-mist">
                        Saat ini seluruh konsultasi dan pemesanan dilayani langsung lewat DM Instagram resmi kami.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a
                            href="{{ $instagramDmUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-magnetic
                            data-track-event="klik_pesan"
                            data-track-position="kontak"
                            class="inline-flex h-12 items-center justify-center gap-2.5 rounded-full bg-koding px-6 text-base font-semibold text-white transition-colors hover:bg-koding-hover active:scale-[0.98]"
                        >
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="2"/>
                                <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/>
                                <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/>
                            </svg>
                            <span>Kirim DM Instagram</span>
                        </a>

                        @if ($whatsappNumber)
                            <a
                                href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo TitipKoding.id, saya mau konsultasi pengerjaan.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-track-event="klik_pesan"
                                data-track-position="kontak_wa"
                                class="inline-flex h-12 items-center justify-center rounded-full border border-line-control px-6 text-base font-semibold text-star transition-colors hover:border-cyan hover:text-cyan"
                            >
                                Chat WhatsApp
                            </a>
                        @else
                            <a
                                href="{{ $instagramProfileUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex h-12 items-center justify-center rounded-full border border-line-control px-6 text-base font-semibold text-star transition-colors hover:border-cyan hover:text-cyan active:scale-[0.98]"
                            >
                                Buka profil {{ $instagramHandle }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if (count($orderSteps) > 0)
            <div data-steps-container class="relative mt-14 sm:mt-16">
                <h3 class="text-lg font-bold text-star">Alur pemesanan</h3>

                <div class="relative mt-7">
                    <div aria-hidden="true" class="pointer-events-none absolute left-0 right-0 top-5 hidden h-px bg-line lg:block">
                        <div data-steps-progress class="h-full origin-left bg-cyan"></div>
                    </div>

                    <ol class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-7">
                        @foreach ($orderSteps as $step)
                            <li data-reveal-step class="relative flex flex-col">
                                <div class="relative z-10 inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line-control bg-cosmos text-sm font-extrabold tabular-nums text-cyan">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </div>
                                <h4 class="mt-4 text-lg font-bold leading-[1.3] text-star">
                                    {{ $step['title'] }}
                                </h4>
                                <p class="mt-2 max-w-[34ch] text-sm leading-[1.6] text-mist sm:text-base">
                                    {{ $step['description'] }}
                                </p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        @endif
    </div>
</section>
