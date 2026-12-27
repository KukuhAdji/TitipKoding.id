@props(['teamMembers'])

@php
    $memberCount = $teamMembers->count();
    $gridClass = match (true) {
        $memberCount === 1 => 'mx-auto max-w-[420px]',
        $memberCount === 2 => 'mx-auto grid max-w-[820px] grid-cols-1 gap-6 sm:grid-cols-2',
        default => 'grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp

<section id="tim" aria-labelledby="tim-heading" class="scroll-mt-4 py-20 sm:py-28 lg:py-32">
    <div class="mx-auto max-w-[1152px] px-5 sm:px-8">
        <div class="max-w-[54ch]">
            <h2
                id="tim-heading"
                data-reveal-heading
                class="text-[clamp(1.875rem,4vw,3rem)] font-extrabold leading-[1.15] tracking-[-0.02em] text-star"
            >
                Kenalan dengan tim kami
            </h2>
            <p data-reveal-copy class="mt-4 text-base leading-[1.65] text-mist sm:text-lg">
                Project kamu dikerjakan langsung oleh developer yang menangani konsultasi dari awal sampai serah terima.
            </p>
        </div>

        @if ($memberCount > 0)
            <div class="mt-12 {{ $gridClass }} lg:mt-14">
                @foreach ($teamMembers as $member)
                    @php
                        $achievements = array_slice(
                            is_array($member['achievements'] ?? null) ? $member['achievements'] : [],
                            0,
                            3
                        );
                        $linkedinUrl = trim((string) ($member['linkedin_url'] ?? ''));
                        $githubUrl = trim((string) ($member['github_url'] ?? ''));
                    @endphp
                    <article
                        data-team-card
                        class="team-card-tilt flex flex-col rounded-2xl border border-line bg-surface p-6 sm:p-7 hover:border-line-control"
                    >
                        @if (! empty($member['photo_path']))
                            @php
                                $photoRel = ltrim((string) $member['photo_path'], '/');
                                $photoFull = public_path($photoRel);
                                $photoVer = is_file($photoFull) ? '?v='.filemtime($photoFull) : '';
                            @endphp
                            <div class="overflow-hidden rounded-xl border border-line bg-cosmos">
                                <img
                                    data-team-photo
                                    src="{{ asset($photoRel).$photoVer }}"
                                    alt="Foto profil {{ $member['name'] }}, developer TitipKoding.id"
                                    width="800"
                                    height="800"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-square w-full object-cover"
                                >
                            </div>
                        @endif

                        <h3 data-team-stagger class="mt-6 text-[1.375rem] font-bold leading-[1.3] tracking-[-0.015em] text-star">
                            {{ $member['name'] }}
                        </h3>

                        <div data-team-stagger class="mt-4 flex flex-wrap gap-2.5">
                            @if ($linkedinUrl !== '')
                                <a
                                    href="{{ $linkedinUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-track-event="klik_sosial_tim"
                                    data-track-label="{{ $member['name'] }} - LinkedIn"
                                    class="inline-flex h-11 items-center gap-2 rounded-full bg-koding px-4 text-sm font-semibold text-white transition-colors hover:bg-koding-hover"
                                >
                                    <span>LinkedIn</span>
                                </a>
                            @else
                                {{-- TODO: Isi kolom linkedin_url di tabel team_members Supabase saat profil siap --}}
                                <button
                                    type="button"
                                    disabled
                                    aria-disabled="true"
                                    title="Tautan LinkedIn belum tersedia"
                                    class="inline-flex h-11 items-center gap-2 rounded-full border border-line-control bg-cosmos/60 px-5 text-sm font-medium text-mist opacity-75"
                                >
                                    <span>LinkedIn</span>
                                </button>
                            @endif

                            @if ($githubUrl !== '')
                                <a
                                    href="{{ $githubUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-track-event="klik_sosial_tim"
                                    data-track-label="{{ $member['name'] }} - GitHub"
                                    class="inline-flex h-11 items-center gap-2 rounded-full border border-line-control px-4 text-sm font-semibold text-star transition-colors hover:border-cyan hover:text-cyan"
                                >
                                    <span>GitHub</span>
                                </a>
                            @else
                                {{-- TODO: Isi kolom github_url di tabel team_members Supabase saat profil siap --}}
                                <button
                                    type="button"
                                    disabled
                                    aria-disabled="true"
                                    title="Tautan GitHub belum tersedia"
                                    class="inline-flex h-11 items-center gap-2 rounded-full border border-line-control bg-cosmos/60 px-5 text-sm font-medium text-mist opacity-75"
                                >
                                    <span>GitHub</span>
                                </button>
                            @endif
                        </div>

                        <div data-team-stagger class="mt-6 border-t border-line pt-5">
                            <p class="text-xs font-semibold text-koding-soft">Edukasi</p>
                            <p class="mt-1 text-base font-medium text-star">
                                {{ $member['education'] }}
                            </p>
                        </div>

                        @if (count($achievements) > 0)
                            <div data-team-stagger class="mt-5 border-t border-line pt-5">
                                <p class="text-xs font-semibold text-koding-soft">Pencapaian</p>
                                <ul class="mt-2.5 space-y-2">
                                    @foreach ($achievements as $achievement)
                                        <li class="flex items-start gap-2.5 text-sm leading-[1.6] text-mist">
                                            <span aria-hidden="true" class="mt-2 h-1.5 w-1.5 shrink-0 bg-cyan"></span>
                                            <span>{{ $achievement }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-10 rounded-2xl border border-line bg-surface p-8">
                <p class="text-base text-mist">
                    Profil tim belum tersedia di database saat ini.
                </p>
            </div>
        @endif
    </div>
</section>
