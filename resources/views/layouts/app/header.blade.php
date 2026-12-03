{{-- Announcement bar --}}
<div class="bg-navy px-3 py-2 text-center text-white sm:px-4">
    <div
        class="mx-auto flex max-w-6xl flex-wrap items-center justify-center
               gap-x-2 gap-y-1 text-xs font-bold md:text-sm"
    >
        <span
            class="h-2 w-2 shrink-0 animate-pulse rounded-full bg-terracotta"
            aria-hidden="true"
        ></span>

        <span>
            Studentenproject Thomas More — Team Momentje

            <span class="hidden sm:inline">
                (Veerle, Jef, Maxim &amp; Ifra)
            </span>
        </span>
    </div>
</div>

{{-- Navigation --}}
<header
    x-data="{ scrolled: window.scrollY > 24 }"
    @scroll.window.passive="scrolled = window.scrollY > 24"
    :class="scrolled
        ? 'bg-cream border-blush/40 shadow-sm'
        : 'bg-transparent border-transparent'"
    class="sticky top-0 z-40 border-b-2
           transition-[background-color,border-color,box-shadow] duration-300"
>
    <div
        class="mx-auto flex h-20 max-w-7xl items-center justify-between
               gap-3 px-4 sm:px-6 lg:px-8"
    >
        {{-- Logo --}}
        <div
            class="group flex min-w-0 items-center gap-2"
        >
            {{-- Logo image --}}
            <div
                class="flex h-11 w-12 shrink-0 items-center justify-center
               transition-colors group-hover:border-terracotta
               sm:h-12 sm:w-14"
            >
                <img
                    src="{{ asset('lemniscaat - Blauw.svg') }}"
                    alt=""
                    class="h-full w-full object-contain"
                >
            </div>

            {{-- Brand name --}}
            <div class="flex min-w-0 flex-col">
        <span
            class="font-serif text-xl font-bold leading-tight tracking-tight
                   text-navy transition-colors
                   sm:text-2xl"
        >
            Momentje
        </span>
            </div>
        </div>

        {{-- Desktop navigation --}}
        <nav
            aria-label="Hoofdnavigatie"
            class="hidden items-center gap-4 whitespace-nowrap text-sm
                   font-bold text-navy xl:flex"
        >
            <a
                href="#hoe-het-werkt"
                class="transition-colors hover:text-terracotta"
            >
                Over Momentje
            </a>

            <a
                href="#zo-werkt-momentje"
                class="transition-colors hover:text-terracotta"
            >
                Hoe het werkt
            </a>

            <a
                href="#inspiratie"
                class="transition-colors hover:text-terracotta"
            >
                Inspiratie
            </a>
            <a
                href="#betaal"
                class="transition-colors hover:text-terracotta"
            >
                Abonnementen
            </a>

        </nav>

        {{-- Desktop button --}}
        <div class="hidden shrink-0 xl:block">
            <flux:button
                target="_blank"
                href="https://docs.google.com/forms/d/e/1FAIpQLSflgutX3mfpjDEMjsIbI8GvCd1Gg6RYnjKs344kQETwUSo9Lg/viewform"

                class="!border-terracotta !bg-terracotta !text-white
                       hover:!bg-[#a04e30]"
            >
                Vul de enquête in (2 min)
            </flux:button>
        </div>

        {{-- Mobile and tablet menu --}}
        <div class="shrink-0 xl:hidden">
            <div class="item-start">
                <flux:button variant="primary" class="!bg-terracotta justify-start
                       hover:!bg-[#a04e30] text-white"
                             href="https://docs.google.com/forms/d/e/1FAIpQLSflgutX3mfpjDEMjsIbI8GvCd1Gg6RYnjKs344kQETwUSo9Lg/viewform"
                >Enquête
                </flux:button>
            </div>
            <flux:dropdown position="bottom" align="end">
                <flux:button
                    icon="bars-3"
                    aria-label="Open navigatiemenu"
                    class="!border-blush !bg-white !text-navy
                   hover:!border-terracotta hover:!bg-cream"
                />

                <flux:menu
                    class="momentje-menu !border-blush !bg-cream !p-2 !shadow-lg"
                >
                    <flux:menu.item
                        href="#hoe-het-werkt"
                        class="!text-navy
           hover:!bg-blush/40
           focus:!bg-blush/40 focus:!text-navy
           active:!bg-blush active:!text-navy"
                    >
                        Over Momentje
                    </flux:menu.item>

                    <flux:menu.item
                        href="#zo-werkt-momentje"
                        class="!text-navy
           hover:!bg-blush/40
           focus:!bg-blush/40 focus:!text-navy
           active:!bg-blush active:!text-navy"
                    >
                        Hoe het werkt
                    </flux:menu.item>

                    <flux:menu.item
                        href="#inspiratie"
                        class="!text-navy
           hover:!bg-blush/40
           focus:!bg-blush/40 focus:!text-navy
           active:!bg-blush active:!text-navy"
                    >
                        Inspiratie
                    </flux:menu.item>

                    <flux:menu.item
                        href="#betaal"
                        class="!text-navy
                    hover:!bg-blush/40
                    focus:!bg-blush/40 focus:!text-navy
                    active:!bg-blush active:!text-navy"
                    >
                        Abonnementen
                    </flux:menu.item>
                </flux:menu>
            </flux:dropdown>
        </div>
    </div>
</header>
