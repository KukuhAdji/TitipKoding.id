@props(['services', 'instagramDmUrl', 'whatsappNumber' => null])

<section id="layanan" aria-labelledby="layanan-heading" class="scroll-mt-4 py-20 sm:py-28 lg:py-32">
    <div class="mx-auto max-w-[1152px] px-5 sm:px-8">
        <div class="max-w-[54ch]">
            <h2
                id="layanan-heading"
                data-reveal-heading
                class="text-[clamp(1.875rem,4vw,3rem)] font-extrabold leading-[1.15] tracking-[-0.02em] text-star"
            >
                Bisa bantu apa saja?
            </h2>
            <p data-reveal-copy class="mt-4 text-base leading-[1.65] text-mist sm:text-lg">
                Pilih layanan di bawah untuk melihat contoh pekerjaan yang biasa kami tangani.
            </p>
        </div>

        @if ($services->isNotEmpty())
            <ol class="mt-10 border-t border-line lg:mt-14">
                @foreach ($services as $service)
                    @php
                        $num = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        $examples = is_array($service['examples'] ?? null) ? $service['examples'] : [];
                        $ctaUrl = $whatsappNumber
                            ? 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode((string) ($service['wa_message'] ?? 'Halo TitipKoding.id, saya mau konsultasi '.$service['title']))
                            : $instagramDmUrl;
                        $ctaLabel = $whatsappNumber
                            ? 'Konsultasi layanan ini lewat WhatsApp'
                            : 'Tanya layanan ini lewat DM Instagram';
                    @endphp
                    <li
                        data-reveal-service
                        x-data="serviceRow"
                        x-bind:data-open="openAttr"
                        class="service-row border-b border-line"
                    >
                        <button
                            type="button"
                            @click="toggle"
                            x-bind:aria-expanded="expandedAttr"
                            aria-controls="service-panel-{{ $loop->iteration }}"
                            class="group flex w-full items-start justify-between gap-4 py-7 text-left transition-colors hover:bg-surface/40 sm:items-center sm:gap-8 sm:px-4 sm:py-9"
                        >
                            <div class="grid min-w-0 flex-1 grid-cols-1 gap-2 sm:grid-cols-[56px_1fr] sm:items-baseline sm:gap-4">
                                <span class="text-sm font-bold tabular-nums text-koding-soft sm:text-base">
                                    {{ $num }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-xl font-bold leading-[1.25] tracking-[-0.015em] text-star transition-colors group-hover:text-cyan sm:text-[1.5rem]">
                                        {{ $service['title'] }}
                                    </h3>
                                    <p class="mt-2 max-w-[60ch] text-base leading-[1.6] text-mist">
                                        {{ $service['description'] }}
                                    </p>
                                </div>
                            </div>

                            <span
                                aria-hidden="true"
                                class="mt-0.5 inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-mist transition-colors group-hover:text-cyan sm:mt-0"
                            >
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="service-plus-icon">
                                    <path d="M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="square"/>
                                    <path d="M12 4V20" stroke="currentColor" stroke-width="2" stroke-linecap="square" class="service-plus-vertical"/>
                                </svg>
                            </span>
                        </button>

                        <div
                            id="service-panel-{{ $loop->iteration }}"
                            x-show="open"
                            x-cloak
                            class="pb-8 sm:pl-[76px] sm:pr-4"
                        >
                            <div class="rounded-xl border border-line bg-surface p-5 sm:p-6">
                                @if (count($examples) > 0)
                                    <p class="text-sm font-semibold text-star">Contoh cakupan pengerjaan:</p>
                                    <ul class="mt-3 space-y-2.5">
                                        @foreach ($examples as $example)
                                            <li class="flex items-start gap-3 text-sm leading-[1.6] text-mist sm:text-base">
                                                <span aria-hidden="true" class="mt-2 h-1.5 w-1.5 shrink-0 bg-cyan"></span>
                                                <span>{{ $example }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
                                    <p class="max-w-[48ch] text-sm text-mist">
                                        Bisa konsultasi dulu tanpa komitmen. Untuk tugas akademik, kami sertakan penjelasan alur kode agar kamu memahami hasilnya.
                                    </p>
                                    <a
                                        href="{{ $ctaUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        data-track-event="klik_pesan"
                                        data-track-position="layanan"
                                        data-track-label="{{ $service['title'] }}"
                                        class="inline-flex h-11 shrink-0 items-center justify-center rounded-full bg-koding px-5 text-sm font-semibold text-white transition-colors hover:bg-koding-hover active:scale-[0.98]"
                                    >
                                        {{ $ctaLabel }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        @else
            <div class="mt-10 rounded-2xl border border-line bg-surface p-8">
                <p class="text-base text-mist">
                    Daftar layanan sedang diperbarui. Hubungi kami lewat DM Instagram untuk menanyakan kebutuhan kodingmu.
                </p>
                <a
                    href="{{ $instagramDmUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-5 inline-flex h-11 items-center rounded-full bg-koding px-5 text-sm font-semibold text-white hover:bg-koding-hover"
                >
                    Konsultasi via DM Instagram
                </a>
            </div>
        @endif
    </div>
</section>
