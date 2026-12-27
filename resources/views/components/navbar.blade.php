@props(['instagramDmUrl'])

<header
    x-data="navbar"
    x-bind:class="headerClasses"
    @keydown.escape.window="closeMobile"
    class="sticky top-0 z-40 transition-colors duration-300"
>
    <div class="mx-auto flex h-18 max-w-[1152px] items-center justify-between gap-4 px-5 sm:h-20 sm:px-8">
        <a
            href="#hero"
            class="inline-flex min-h-[44px] items-center gap-2.5 text-star transition-opacity hover:opacity-90"
            aria-label="TitipKoding.id, kembali ke atas"
        >
            <svg width="36" height="22" viewBox="0 0 648 388" fill="none" aria-hidden="true" class="shrink-0">
                <path d="M194 12L12 194L194 376V294L94 194L194 94V12Z" fill="#245FE6"/>
                <path d="M324 50L474 200L431 243L324 136L217 243L174 200L324 50Z" fill="#0AB1D1"/>
                <path d="M454 12L636 194L454 376V294L554 194L454 94V12Z" fill="#245FE6"/>
            </svg>
            <span class="text-lg font-extrabold tracking-[-0.02em] text-star">
                TitipKoding<span class="text-cyan">.id</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="relative hidden items-center gap-1 md:flex">
            <a
                href="#layanan"
                data-nav-link
                class="inline-flex min-h-[44px] items-center rounded-full px-4 text-sm font-medium text-mist transition-colors hover:text-star data-[active=true]:text-star"
            >
                Layanan
            </a>
            <a
                href="#portofolio"
                data-nav-link
                class="inline-flex min-h-[44px] items-center rounded-full px-4 text-sm font-medium text-mist transition-colors hover:text-star data-[active=true]:text-star"
            >
                Portofolio
            </a>
            <a
                href="#tim"
                data-nav-link
                class="inline-flex min-h-[44px] items-center rounded-full px-4 text-sm font-medium text-mist transition-colors hover:text-star data-[active=true]:text-star"
            >
                Tim
            </a>
            <a
                href="#kontak"
                data-nav-link
                class="inline-flex min-h-[44px] items-center rounded-full px-4 text-sm font-medium text-mist transition-colors hover:text-star data-[active=true]:text-star"
            >
                Kontak
            </a>

            <span
                data-nav-caret
                aria-hidden="true"
                class="nav-caret-indicator pointer-events-none absolute -bottom-0.5 left-0 opacity-0"
            >
                <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                    <path d="M5 0L10 5.2L8.6 6L5 2.3L1.4 6L0 5.2L5 0Z" fill="#0AB1D1"/>
                </svg>
            </span>
        </nav>

        <div class="hidden md:block">
            <a
                href="{{ $instagramDmUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                data-track-event="klik_pesan"
                data-track-position="navbar"
                class="inline-flex h-11 items-center justify-center rounded-full bg-koding px-5 text-sm font-semibold text-white transition-colors hover:bg-koding-hover active:scale-[0.98]"
            >
                Pesan sekarang
            </a>
        </div>

        <button
            type="button"
            @click="toggleMobile"
            x-bind:aria-expanded="mobileExpanded"
            aria-controls="mobile-nav-drawer"
            class="inline-flex min-h-[44px] min-w-[44px] items-center gap-2 rounded-full border border-line-control bg-surface px-4 text-sm font-semibold text-star transition-colors hover:border-cyan hover:text-cyan md:hidden"
        >
            <svg width="16" height="14" viewBox="0 0 16 14" fill="none" aria-hidden="true">
                <path d="M0 1H16M0 7H16M0 13H16" stroke="currentColor" stroke-width="1.75"/>
            </svg>
            <span x-text="mobileButtonText">Menu</span>
        </button>
    </div>

    <div
        id="mobile-nav-drawer"
        x-show="mobileOpen"
        x-cloak
        class="border-b border-line bg-cosmos/95 px-5 pb-6 pt-3 shadow-2xl md:hidden"
    >
        <nav aria-label="Navigasi ponsel" class="flex flex-col gap-1">
            <a
                href="#layanan"
                @click="closeMobile"
                class="flex min-h-[48px] items-center rounded-xl px-3 text-base font-semibold text-star hover:bg-surface hover:text-cyan"
            >
                Layanan
            </a>
            <a
                href="#portofolio"
                @click="closeMobile"
                class="flex min-h-[48px] items-center rounded-xl px-3 text-base font-semibold text-star hover:bg-surface hover:text-cyan"
            >
                Portofolio
            </a>
            <a
                href="#tim"
                @click="closeMobile"
                class="flex min-h-[48px] items-center rounded-xl px-3 text-base font-semibold text-star hover:bg-surface hover:text-cyan"
            >
                Tim
            </a>
            <a
                href="#kontak"
                @click="closeMobile"
                class="flex min-h-[48px] items-center rounded-xl px-3 text-base font-semibold text-star hover:bg-surface hover:text-cyan"
            >
                Kontak
            </a>
            <div class="mt-3 pt-3 border-t border-line">
                <a
                    href="{{ $instagramDmUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    @click="closeMobile"
                    data-track-event="klik_pesan"
                    data-track-position="navbar_mobile"
                    class="flex h-12 w-full items-center justify-center rounded-full bg-koding px-6 text-base font-semibold text-white transition-colors hover:bg-koding-hover"
                >
                    Pesan sekarang
                </a>
            </div>
        </nav>
    </div>
</header>
