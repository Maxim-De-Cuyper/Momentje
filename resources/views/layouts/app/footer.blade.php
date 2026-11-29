<footer class="border-t-2 border-earth bg-navy text-cream">
    <div class="mx-auto  space-y-8 px-4 py-12 sm:px-6 lg:px-8">

        {{-- Logo and team information --}}
        <div
            class="flex flex-col items-center justify-between gap-6
                   text-center md:flex-row md:text-left"
        >
            {{-- Logo --}}
            <a href="#over" class="flex items-center gap-3">
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center
                           rounded-xl  font-serif text-xl
                           font-bold text-white shadow-sm"
                >
                    <img
                        src="{{ asset('lemniscaat - Blauw.svg') }}"
                        alt=""
                        class="h-full w-full object-contain brightness-0 invert-100"
                    >
                </div>

                <div class="text-left">
                    <span class="font-serif text-xl font-bold text-white">
                        Momentje
                    </span>

                    <p class="text-xs text-blush">
                        Studentenproject Thomas More • 2026
                    </p>
                </div>
            </a>

            {{-- Team --}}
            <div class="space-y-1 text-xs text-cream/80 md:text-right">
                <p>
                    <strong class="text-white">Teamleden:</strong>

                    <a href="https://www.linkedin.com/in/veerle-boeckx/" target="_blank" rel="noopener noreferrer"
                       class="hover:underline">
                        Veerle Boeckx
                    </a>,

                    <a href="https://www.linkedin.com/in/jefcoppens/" target="_blank" rel="noopener noreferrer"
                       class="hover:underline">
                        Jef Coppens
                    </a>,

                    <a href="https://www.linkedin.com/in/maxim-de-cuyper/" target="_blank" rel="noopener noreferrer"
                       class="hover:underline">
                        Maxim De Cuyper
                    </a>

                    &amp;

                    <a href="https://www.linkedin.com/in/ifra-raja-liaqat/" target="_blank" rel="noopener noreferrer"
                       class="hover:underline">
                        Ifra Raja Liaqat
                    </a>
                </p>

                <p>Ondernemerschap &amp; MVP-Validatie</p>
            </div>
        </div>

        {{-- Copyright and links --}}
        <div
            class="flex flex-col items-center justify-between gap-5
                   border-t border-white/10 pt-6 text-center
                   sm:flex-row sm:text-left"
        >
            <p class="text-xs text-cream/70">
                &copy; 2026 Momentje Startup Project. Alle rechten voorbehouden.
            </p>

            <nav
                aria-label="Footernavigatie"
                class="flex flex-wrap items-center justify-center gap-x-5
                       gap-y-3 text-xs font-bold text-white sm:justify-end"
            >
                <a
                    href="#zo-werkt-momentje"
                    class="transition-colors hover:text-blush"
                >
                    Hoe werkt Momentje
                </a>

                <a href="#enquete" class="transition-colors hover:text-blush">
                    Enquête
                </a>
            </nav>
        </div>
    </div>
</footer>
