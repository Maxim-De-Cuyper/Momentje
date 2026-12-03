@php
    $activities = [
        [
            'icon' => 'cake',
            'title' => 'Doe een mini-proeverij.',
            'description' => 'Proef drie soorten chocolade of koekjes met je ogen dicht. Wie raadt de meeste smaken?',
        ],
        [
            'icon' => 'musical-note',
            'title' => 'Geef elkaar een liedje cadeau.',
            'description' => 'Kies elk één nummer voor de ander en vertel waarom je net dat liedje koos.',
        ],
        [
            'icon' => 'camera',
            'title' => 'Maak een gekke familiefoto na.',
            'description' => 'Zoek een oude foto en probeer dezelfde pose, blik of outfit na te bootsen.',
        ],
        [
            'icon' => 'fire',
            'title' => 'Maak samen iets lekkers.',
            'description' => 'Laat de bomma voordoen hoe ze haar wafels maakt, of laat het kleinkind zijn favoriete dessert leren maken aan de bomma.',
        ],
        [
            'icon' => 'sparkles',
            'title' => 'Leer elkaar een trucje.',
            'description' => 'Een kaarttruc, een servet vouwen of een foto maken met de zelfontspanner. Ieder leert de ander iets.',
        ],
        [
            'icon' => 'map',
            'title' => 'Wandel langs een plek van vroeger.',
            'description' => 'Loop even langs de oude school, het eerste huis of de vroegere buurtwinkel en vertel wat daar te beleven viel.',
        ],
        [
            'icon' => 'document-text',
            'title' => 'Speel ‘Van wie is dit verhaal?’',
            'description' => 'Schrijf elk een grappige herinnering op een briefje. Lees ze voor en raad wie wat heeft meegemaakt.',
        ],
        [
            'icon' => 'envelope',
            'title' => 'Schrijf samen een kaartje.',
            'description' => 'Kies iemand die jullie allebei kennen en schrijf elk één zin om die persoon te verrassen.',
        ],
    ];
@endphp
@php
    $questions = [
        'Wat was je lievelingsvak op school?',
        'Aan welke leraar heb je levendige herinneringen?',
        'Welk kattenkwaad haalde je uit als kind?',
        'Wat is je lievelingsboom en waarom?',
        'Welk liedje zing je altijd mee, ook al ken je maar de helft van de tekst?',
        'Welke bijnaam had je vroeger? Hoe ben je eraan gekomen?',
        'Met welke outfit van vroeger zou je vandaag nog durven buitenkomen?',
        'Wat heb je ooit gekookt dat écht anders uitdraaide dan gepland?',
        'Welke gewoonte van onze familie zou je aan iemand anders moeilijk kunnen uitleggen?',
        'Welke oude familiefoto zouden we samen opnieuw moeten maken?',
        'Welk woord of zinnetje zeg jij zo vaak dat de familie het intussen kan afmaken?',
        'Wat zou jij ons kunnen leren in vijf minuten?',
        'Als jij morgen de baas bent over het familiemenu, wat eten we dan?',
        'Als ons volgende familie-uitje een verrassingsuitstap is, waar neem jij ons dan mee naartoe?',
    ];
@endphp

<x-layouts::momentje title="Home">
    <!-- Main Content Area -->


    <!-- HERO SECTION (#over) - Pure White Background, Pure Black Body Text -->
    <section id="over" class="border-b border-slate-200 bg-white py-16 md:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">

                <!-- Text -->
                <div class="lg:col-span-7">

                    <h1
                        class="mt-6 max-w-2xl font-serif text-4xl font-bold leading-tight tracking-tight text-navy sm:text-5xl lg:text-6xl"
                    >
                        Een strikje rond jullie
                        <span class="text-terracotta">herinneringen</span>.
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600 md:text-xl">
                        Vind iets fijns om samen te doen, ontdek elkaars verhalen en bewaar
                        wat jullie beleven in een filmpje of een boek.
                    </p>


                </div>

                <!-- Illustration -->
                <div class="lg:col-span-5">
                    <div
                        class="flex min-h-64 items-center justify-center overflow-hidden rounded-[2rem] bg-cream p-8 sm:min-h-80 sm:p-12"
                    >
                        <img
                            src="{{ asset('lemniscaat_-_Momentje_blauw.svg') }}"
                            alt=""
                            class="h-full w-auto max-w-sm object-contain"
                        >
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- HOE WERKT MOMENTJE? SECTION (#hoe-het-werkt) - Soft Warm Cream Background with Warm Story Card -->
    <section id="hoe-het-werkt" class="py-16 md:py-24 bg-cream border-b border-blush/40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Main card -->
            <div
                class="md:col-span-2 bg-white border-2 border-navy/20 rounded-3xl p-5 sm:p-12 shadow-sm text-left space-y-5 text-black text-lg leading-relaxed">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy">
                    Heb je een <span class="text-terracotta">momentje</span>?
                </h2>

                <p>
                    Een momentje voor warme aanwezigheid met je ouders en familie?
                </p>

                <p>
                    Voor echte verbinding.<br>
                    Voor samen fijne dingen doen.<br>
                    Voor babbelen met elkaar.
                </p>

                <p>
                    Allemaal kleine gelukjes die je hart verwarmen.
                </p>

                <p>
                    Onze app <em>Momentje</em> is er om al jullie gelukjes te vangen:
                </p>

                <ul class="list-disc pl-6 space-y-2 text-black">
                    <li>gesprekjes in een tekst vatten,</li>
                    <li>die fijne uitstap op foto of video vastleggen,</li>
                    <li>dat wafelrecept van de bomma mooi vormgeven,</li>
                    <li>en zoveel meer...</li>
                </ul>

                <p>
                    Momentje tovert jullie gelukjes <br>
                    om tot een prachtig filmpje <br>
                    of verzamelt ze in een mooi boek. <br>
                    Om te koesteren.
                </p>

                <p class="font-serif text-xl font-bold md:text-2xl text-navy pt-2">
                    Momentjes met een <span class="font-black text-terracotta">strikje rond</span>.
                </p>
            </div>

            <!-- Right-hand cards -->
            <div class="grid grid-cols-1 gap-4 md:grid-rows-2">

                <!-- Quote -->
                <div class="bg-white border-2 border-navy/20 rounded-3xl p-5 sm:p-12 shadow-sm flex flex-col">
                    <h3 class="font-serif text-3xl md:text-4xl font-bold text-navy">
                        Er is maar weinig nodig om gelukkig te kunnen
                        <span class="text-terracotta">leven</span>.
                    </h3>

                    <div class="flex items-center gap-2 italic mt-auto pt-6">
                        <span class="h-10 w-1 rounded-full bg-terracotta"></span>

                        <div>
                            <p class="font-serif text-sm font-bold text-navy">
                                Marcus Aurelius
                            </p>
                            <p class="text-xs text-navy/80">
                                Romeins keizer · 121–180
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Survey -->
                <div class="bg-white border-2 border-navy/20 rounded-3xl p-5 sm:p-12 shadow-sm flex flex-col">
                    <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy">
                        Welke leuke <span class="text-terracotta">momentjes</span> wil jij beleven?
                    </h2>

                    <p class="text-lg text-black leading-relaxed mt-6">
                        Vertel het ons!
                    </p>

                    <div class="mt-6">
                        <a
                            href="https://docs.google.com/forms/d/e/1FAIpQLSflgutX3mfpjDEMjsIbI8GvCd1Gg6RYnjKs344kQETwUSo9Lg/viewform"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-terracotta px-5 py-2.5 text-center text-sm font-bold text-white transition-colors hover:bg-[#a04e30]"
                        >
                            Vul de enquête in (2 min)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ZO WERKT MOMENTJE SECTION (#zo-werkt-momentje) - Soft Warm Cream Background -->
    <section id="zo-werkt-momentje" class="py-16 md:py-24 border-b border-slate-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <!-- Section header -->
            <div class="text-center space-y-3">

                <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy">
                    Zo werkt <span class="text-terracotta">Momentje</span>
                </h2>
            </div>

            <!-- Step cards -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch relative">

                <!-- Step 1 -->
                <div class="relative">

                    <div
                        class="group relative h-full overflow-hidden rounded-3xl bg-white p-8 shadow-md transition-all duration-300 ease-out hover:-translate-y-2 hover:shadow-xl"
                    >

                        <div class="absolute inset-x-0 top-0 h-2 bg-navy"></div>

                        <span
                            class="pointer-events-none absolute -right-2 top-2 select-none font-serif text-9xl font-bold leading-none text-navy/5"
                            aria-hidden="true"
                        >
                        1
                    </span>

                        <div class="relative flex h-full flex-col">

                            <!-- Flux icon -->
                            <div
                                class="mb-8 flex h-16 items-center text-navy origin-left transition-transform duration-300 ease-out group-hover:scale-110"
                            >
                                <flux:icon.chat-bubble-left-right class="size-10"/>
                            </div>

                            <p class="mb-3 text-xs font-bold uppercase tracking-widest text-navy/50">
                                Stap 01 · Ontdek
                            </p>

                            <h3 class="font-serif text-2xl font-bold leading-tight text-navy">
                                Kies een activiteit of gespreksonderwerp
                            </h3>

                            <p class="mt-4 text-base leading-relaxed text-navy/70">
                                Welk liedje brengt je 20 jaar terug in de tijd?
                            </p>

                            <div class="mt-8 h-px w-12 bg-navy/20"></div>
                        </div>
                    </div>

                    <!-- Arrow to step 2 -->
                    <div
                        class="pointer-events-none absolute -bottom-4 left-1/2 z-10 flex h-7 w-7 -translate-x-1/2 translate-y-1/2 items-center justify-center rounded-full bg-white text-navy shadow-sm lg:-right-4 lg:bottom-auto lg:left-auto lg:top-1/2 lg:translate-x-1/2 lg:-translate-y-1/2"
                        aria-hidden="true"
                    >
                        <flux:icon.arrow-right class="size-4 rotate-90 lg:rotate-0"/>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative">

                    <div
                        class="group relative h-full overflow-hidden rounded-3xl bg-white p-8 shadow-md transition-all duration-300 ease-out hover:-translate-y-2 hover:shadow-xl"
                    >

                        <div class="absolute inset-x-0 top-0 h-2 bg-terracotta"></div>

                        <span
                            class="pointer-events-none absolute -right-2 top-2 select-none font-serif text-9xl font-bold leading-none text-terracotta/10"
                            aria-hidden="true"
                        >
                        2
                    </span>

                        <div class="relative flex h-full flex-col">

                            <!-- Flux icon -->
                            <div
                                class="mb-8 flex h-16 items-center text-terracotta origin-left transition-transform duration-300 ease-out group-hover:scale-110"
                            >
                                <flux:icon.camera class="size-10"/>
                            </div>

                            <p class="mb-3 text-xs font-bold uppercase tracking-widest text-terracotta">
                                Stap 02 · Bewaar
                            </p>

                            <h3 class="font-serif text-2xl font-bold leading-tight text-navy">
                                Bewaar wat jullie beleven
                            </h3>

                            <p class="mt-4 text-base leading-relaxed text-navy/70">
                                De app vormt jullie gesprek om naar een tekst. Trek ook een leuke foto.
                            </p>

                            <div class="mt-8 h-px w-12 bg-terracotta/40"></div>
                        </div>
                    </div>

                    <!-- Arrow to step 3 -->
                    <div
                        class="pointer-events-none absolute -bottom-4 left-1/2 z-10 flex h-7 w-7 -translate-x-1/2 translate-y-1/2 items-center justify-center rounded-full bg-white text-terracotta shadow-sm lg:-right-4 lg:bottom-auto lg:left-auto lg:top-1/2 lg:translate-x-1/2 lg:-translate-y-1/2"
                        aria-hidden="true"
                    >
                        <flux:icon.arrow-right class="size-4 rotate-90 lg:rotate-0"/>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative">

                    <div
                        class="group relative h-full overflow-hidden rounded-3xl bg-white p-8 shadow-md transition-all duration-300 ease-out hover:-translate-y-2 hover:shadow-xl"
                    >

                        <div class="absolute inset-x-0 top-0 h-2 bg-earth"></div>

                        <span
                            class="pointer-events-none absolute -right-2 top-2 select-none font-serif text-9xl font-bold leading-none text-earth/10"
                            aria-hidden="true"
                        >
                        3
                    </span>

                        <div class="relative flex h-full flex-col">

                            <!-- Flux icon -->
                            <div
                                class="mb-8 flex h-16 items-center text-earth origin-left transition-transform duration-300 ease-out group-hover:scale-110"
                            >
                                <flux:icon.book-open class="size-10"/>
                            </div>

                            <p class="mb-3 text-xs font-bold uppercase tracking-widest text-earth">
                                Stap 03 · Herbeleef
                            </p>

                            <h3 class="font-serif text-2xl font-bold leading-tight text-navy">
                                Kijk er samen op terug
                            </h3>

                            <p class="mt-4 text-base leading-relaxed text-navy/70">
                                Bekijk jullie momentje in het fotoboek.
                            </p>

                            <div class="mt-8 h-px w-12 bg-earth/40"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book page example -->
            <div class="bg-white border-2 border-navy/25 rounded-3xl p-6 sm:p-10 shadow-md space-y-6">

                <!-- Top label bar -->
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b-2 border-slate-200 pb-4">
                    <h3 class="font-serif font-bold text-xl sm:text-2xl text-navy">
                        Voorbeeld uit het <span class="text-terracotta">Momentjes-boek</span>
                    </h3>

                    <span
                        class="inline-block self-start sm:self-auto text-xs font-extrabold uppercase tracking-wider text-earth bg-cream px-3.5 py-1.5 rounded-full border border-blush"
                    >
                    Momentjesboek • Pagina 14
                </span>
                </div>

                <!-- Book spread -->
                <div
                    class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center bg-cream/60 border border-blush rounded-2xl p-6 sm:p-8">

                    <!-- Photo -->
                    <div class="md:col-span-5">
                        <div
                            class="bg-white p-3 pb-6 rounded-xl shadow-md border border-blush/80 transform -rotate-1 space-y-3">

                            <img
                                src="{{ asset('pexels-mikhail-nilov-8307717.jpg') }}"
                                alt=""
                                class="h-auto w-full max-w-sm object-contain"
                            >

                            <p class="font-serif italic text-center text-sm font-semibold text-navy">
                                Zondagnamiddag bij oma &amp; opa • Oktober 2026
                            </p>
                        </div>
                    </div>

                    <!-- Quote and story -->
                    <div class="md:col-span-7 space-y-4">


                        <h4 class="font-serif font-bold text-navy text-xl sm:text-2xl">
                            Welk liedje brengt je 20 jaar terug in de tijd?
                        </h4>

                        <blockquote
                            class="border-l-4 border-terracotta pl-4 italic font-serif text-lg sm:text-xl text-black leading-relaxed">
                            “Zodra ik ‘La Vie en Rose’ hoor, sta ik meteen weer in de danszaal van het dorp in 1974.
                            Jullie opa vroeg me toen ten dans met zijn zondagse kostuum aan — en we zijn nooit meer
                            gestopt met lachen.”
                        </blockquote>

                        <p class="text-sm font-bold text-earth pt-1">
                            — Verteld door Bomma Maria (79) • Opgenomen tijdens ons koffiemomentje
                        </p>
                    </div>

                </div>
            </div>


        </div>
    </section>

    <!-- CADEAU & FAMILIEKEUZE SECTION (#cadeau) - Pure White Background, 2-Column Layout -->
    <section id="cadeau" class="py-16 md:py-24 bg-cream border-b border-blush/40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch">

                <!-- Left Column (6 cols): Het mooiste cadeau mini-form -->
                <div
                    class=" md:col-span-6 bg-white border-2 border-navy rounded-3xl p-5 sm:p-8 shadow-sm flex
                    flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <h2 class="font-serif font-bold text-2xl md:text-3xl text-navy">
                            Het mooiste <span class="text-terracotta">cadeau</span>
                        </h2>

                        <p class="text-base text-black">Welke herinnering wil jij graag bewaren? De mogelijkheid om
                            verhalen te versturen komt later beschikbaar.</p>
                    </div>
                </div>

                <!-- Right Column (6 cols): Cadeau geven, zelf gebruiken of krijgen -->
                <div
                    class="md:col-span-6 bg-white border-2 border-navy rounded-3xl p-5 sm:p-8 shadow-sm flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <h2 class="font-serif font-bold text-2xl md:text-3xl text-navy leading-snug">
                            Zou je <span class="text-terracotta">Momentje</span> zelf gebruiken, cadeau geven of
                            graag krijgen?
                        </h2>
                        <p class="text-base md:text-lg text-black leading-relaxed">
                            Of je nu samen met je ouders herinneringen wilt vastleggen, een betekenisvol geschenk
                            zoekt voor een verjaardag of zelf graag zo'n boek zou ontvangen: we horen het graag van
                            je!
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- INSPIRATIE & IK WIL IETS DOEN SECTION -->
    <section
        id="inspiratie"
        class="border-b border-slate-200 bg-white py-16 md:py-24"
    >
        <div class="mx-auto max-w-7xl space-y-12 px-4 sm:px-6 lg:px-8">

            {{-- Introductie --}}
            <div
                class="mx-auto max-w-4xl space-y-5 rounded-3xl border-2
                   border-navy/20 bg-white p-8 text-left text-lg
                   leading-relaxed text-black shadow-sm sm:p-12"
            >


                <h2
                    class="font-serif text-3xl font-bold leading-snug
                       text-navy md:text-4xl"
                >
                    Wanneer nam je voor het laatst even tijd om <span class="text-terracotta">samen</span> te zijn met
                    je familie?
                </h2>

                <div class="space-y-3 font-medium text-black">
                    <p>Wat weet je eigenlijk echt over hen?</p>
                    <p>Wanneer hadden jullie samen dolle pret?</p>
                    <p>Weet je welke muziek hun absolute favoriet is?</p>
                    <p>Weet je wat hen bezighoudt?</p>
                    <p>Dat recept voor wafels dat nog van overgrootmoeder kwam?</p>
                </div>

                <p
                    class="pt-2 font-serif text-xl font-bold text-terracotta
                       md:text-2xl"
                >
                    Vind hier alvast wat inspiratie!
                </p>
            </div>

            {{-- Carrousel --}}
            <div
                x-data="{
                current: 0,
                total: {{ count($activities) }},

                previous() {
                    this.current = (this.current - 1 + this.total) % this.total;
                },

                next() {
                    this.current = (this.current + 1) % this.total;
                },

                sendIdea(title, description) {
                    ideaType = 'Activiteit';
                    ideaText = title + ' ' + description;
                    ideaOpen = true;
                }
            }"
                class="space-y-6"
                aria-label="Inspiratie voor activiteiten"
                aria-roledescription="carrousel"
            >

                {{-- Titel en knoppen --}}
                <div
                    class="flex flex-col gap-4 border-b-2 border-blush/60 pb-4
                       sm:flex-row sm:items-end sm:justify-between"
                >
                    <div>

                        <h3 class="mt-1 font-serif text-2xl font-bold text-navy md:text-3xl">
                            Ik wil iets
                            <span class="text-terracotta">doen</span>
                        </h3>

                        <p class="mt-2 text-sm font-bold text-black">
                            Voorbeelden doe-momentjes
                        </p>
                    </div>


                </div>

                {{-- Activiteitenkaarten --}}
                <div
                    class="relative mx-auto h-[260px] max-w-6xl
                       overflow-hidden sm:h-[260px]"
                >
                    @foreach ($activities as $index => $activity)
                        <div
                            class="contents"
                            :class="current === {{ $index }}
                            ? '[&>*]:brightness-100'
                            : '[&>*]:brightness-75'"
                            :inert="current !== {{ $index }}"
                        >
                            <x-activity-card
                                :index="$index"
                                :icon="$activity['icon']"
                                :title="$activity['title']"
                                :description="$activity['description']"
                            />
                        </div>
                    @endforeach
                </div>
                <div class="flex w-full items-center justify-center">
                    <div class="flex items-center gap-3">

                        <button
                            type="button"
                            @click="previous()"
                            aria-label="Vorige activiteit"
                            class="flex h-11 w-11 items-center justify-center
           rounded-full border-2 border-navy bg-white
           text-navy transition-colors
           hover:bg-navy hover:text-white"
                        >
                            <flux:icon.arrow-left class="size-5" aria-hidden="true"/>
                        </button>

                        <span
                            class="min-w-14 text-center text-sm font-bold text-navy"
                            aria-live="polite"
                            x-text="`${current + 1} / ${total}`"
                        ></span>

                        <button
                            type="button"
                            @click="next()"
                            aria-label="Volgende activiteit"
                            class="flex h-11 w-11 items-center justify-center
           rounded-full border-2 border-navy bg-white
           text-navy transition-colors
           hover:bg-navy hover:text-white"
                        >
                            <flux:icon.arrow-right class="size-5" aria-hidden="true"/>
                        </button>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- IK WIL EEN VERHAAL HOREN SECTION (#verhalen) - Pure White Background (14 Story Prompt Tiles) -->
    @php
        $questions = [
            'Wat was je lievelingsvak op school?',
            'Aan welke leraar heb je levendige herinneringen?',
            'Welk kattenkwaad haalde je uit als kind?',
            'Wat is je lievelingsboom en waarom?',
            'Welk liedje zing je altijd mee, ook al ken je maar de helft van de tekst?',
            'Welke bijnaam had je vroeger? Hoe ben je eraan gekomen?',
            'Met welke outfit van vroeger zou je vandaag nog durven buitenkomen?',
            'Wat heb je ooit gekookt dat écht anders uitdraaide dan gepland?',
            'Welke gewoonte van onze familie zou je aan iemand anders moeilijk kunnen uitleggen?',
            'Welke oude familiefoto zouden we samen opnieuw moeten maken?',
            'Welk woord of zinnetje zeg jij zo vaak dat de familie het intussen kan afmaken?',
            'Wat zou jij ons kunnen leren in vijf minuten?',
            'Als jij morgen de baas bent over het familiemenu, wat eten we dan?',
            'Als ons volgende familie-uitje een verrassingsuitstap is, waar neem jij ons dan mee naartoe?',
        ];
    @endphp

    <section
        id="verhalen"
        class="border-b bg-cream border-b border-blush/40 py-16 md:py-24"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- Title --}}
            <div class="space-y-3 text-center">

                <h2 class="font-serif text-3xl font-bold text-navy md:text-4xl">
                    Ik wil een verhaal
                    <span class="text-terracotta">horen</span>
                </h2>

                <p class="mx-auto max-w-xl text-base text-black md:text-lg">
                    Trek een vraag uit de doos en ontdek een nieuw verhaal.
                </p>
                Voorbeeldvragen
            </div>


            {{-- Story box --}}
            <div
                x-data="{
                questions: @js($questions),
                currentIndex: null,
                question: '',
                showQuestion: false,
                timer: null,

                drawQuestion() {
                    if (this.timer) {
                        clearTimeout(this.timer);
                    }

                    this.showQuestion = false;

                    this.timer = setTimeout(() => {
                        let nextIndex;

                        do {
                            nextIndex = Math.floor(
                                Math.random() * this.questions.length
                            );
                        } while (
                            this.questions.length > 1
                            && nextIndex === this.currentIndex
                        );

                        this.currentIndex = nextIndex;
                        this.question = this.questions[nextIndex];
                        this.showQuestion = true;
                        this.timer = null;
                    }, 250);
                },

                sendQuestion() {
                    ideaType = 'Gespreksvraag';
                    ideaText = this.question;
                    ideaOpen = true;
                }
            }"
                class="mx-auto max-w-xl"
            >
                <div class="mx-auto flex max-w-lg flex-col items-center">

                    {{-- Question card --}}
                    <div
                        class="relative h-[22rem] w-full overflow-hidden sm:h-[24rem]"
                    >
                        <div
                            x-cloak
                            x-show="showQuestion"
                            x-transition:enter="transition duration-500 ease-out"
                            x-transition:enter-start="translate-y-32 opacity-0"
                            x-transition:enter-end="translate-y-0 opacity-100"
                            x-transition:leave="transition duration-200 ease-in"
                            x-transition:leave-start="translate-y-0 opacity-100"
                            x-transition:leave-end="translate-y-24 opacity-0"
                            class="absolute inset-x-3 bottom-0 sm:inset-x-12"
                        >
                            <x-story-card
                                :dynamic="true"
                                :show-button="false"
                            />
                        </div>
                    </div>

                    {{-- Box --}}
                    <div class="relative z-10 w-full">

                        {{-- Top edge --}}
                        <div
                            class="relative mx-3 h-8 rounded-t-xl
                               border border-[#9d4b31] bg-[#d18468] shadow-sm"
                            aria-hidden="true"
                        >
                            <div
                                class="absolute inset-x-8 top-2.5 h-2
                                   rounded-full bg-[#783e31]/70"
                            ></div>
                        </div>

                        {{-- Front --}}
                        <div
                            class="relative -mt-1 overflow-hidden rounded-b-3xl
                               rounded-t-md border border-[#9d4b31]
                               bg-terracotta px-6 pb-9 pt-8
                               text-center shadow-xl"
                        >
                            <div
                                class="pointer-events-none absolute inset-3
                                   rounded-b-2xl rounded-t-sm
                                   border border-white/20"
                                aria-hidden="true"
                            ></div>

                            <div class="relative space-y-4">

                                <div class="space-y-1">
                                    <h3
                                        class="font-serif text-2xl font-bold
                                           text-white sm:text-3xl"
                                    >
                                        De verhalenbox
                                    </h3>

                                    <p class="text-sm text-white/90">
                                        Kleine vragen, mooie verhalen.
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    @click="drawQuestion()"
                                    class="inline-flex items-center justify-center gap-2
                                       rounded-xl bg-white px-6 py-3
                                       text-sm font-bold text-navy shadow-sm
                                       transition-colors hover:bg-cream"
                                >
                                    <flux:icon
                                        name="arrow-up"
                                        class="size-5 !text-current"
                                    />

                                    <span
                                        x-text="currentIndex === null
                                        ? 'Trek een vraag'
                                        : 'Trek een andere vraag'"
                                    ></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        id="betaal"
        class="border-b border-slate-200 bg-white py-16 md:py-24"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- Section heading --}}
            <div class="mx-auto max-w-2xl text-center">


                <h2 class="mt-4 font-serif text-3xl font-bold text-navy md:text-4xl">
                    Kies wat past bij jullie
                    <span class="text-terracotta">momenten</span>
                </h2>

                <p class="mt-4 text-base leading-relaxed text-navy/80 md:text-lg">
                    Kies hoe je betaalt en ontdek wat er allemaal bij Momentje inbegrepen is.
                </p>
            </div>

            {{-- Subscription card --}}
            <div
                class="mt-10 overflow-hidden rounded-3xl border-2 border-navy
                   bg-white shadow-sm md:mt-12"
            >
                {{-- Subscription introduction --}}
                <div class="border-b border-blush/60 p-6 sm:p-8 lg:p-10">
                    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                        <div class="max-w-xl space-y-3">
                            <h3 class="font-serif text-2xl font-bold text-navy sm:text-3xl">
                                Het Momentje-abonnement
                            </h3>

                            <p class="leading-relaxed text-navy/80">
                                Met één abonnement heb je alles bij de hand om samen
                                bijzondere momenten te beleven en te bewaren.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                        <span
                            class="inline-flex items-center gap-2
                                   p-2 text-sm font-bold text-navy"
                        >
                            <flux:icon
                                name="calendar"
                                class="size-4 text-terracotta"
                            />
                            Per maand
                        </span>

                            <span
                                class="inline-flex items-center gap-2
                                   p-2 text-sm font-bold text-navy"
                            >
                            <flux:icon
                                name="calendar-days"
                                class="size-4 text-terracotta"
                            />
                            Per jaar
                        </span>
                        </div>
                    </div>
                </div>

                {{-- Included features --}}
                <div class="p-6 sm:p-8 lg:p-10">
                    <p class="text-sm font-bold uppercase tracking-wider text-earth">
                        Inbegrepen in je abonnement
                    </p>

                    <div class="mt-6 grid gap-6 sm:grid-cols-3">
                        <div class="flex items-start gap-4">
                            <div
                                class="flex size-11 shrink-0 items-center justify-center
                                   rounded-2xl bg-cream text-terracotta"
                            >
                                <flux:icon name="chat-bubble-left-right" class="size-6"/>
                            </div>

                            <div>
                                <h4 class="font-bold text-navy">
                                    Ideeën om te delen
                                </h4>

                                <p class="mt-1 text-sm leading-relaxed text-navy/75">
                                    Gespreksvragen en activiteiten om samen van te genieten.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div
                                class="flex size-11 shrink-0 items-center justify-center
                                   rounded-2xl bg-cream text-terracotta"
                            >
                                <flux:icon name="heart" class="size-6"/>
                            </div>

                            <div>
                                <h4 class="font-bold text-navy">
                                    Momenten bewaren
                                </h4>

                                <p class="mt-1 text-sm leading-relaxed text-navy/75">
                                    Bewaar jullie bijzondere momenten op één plek.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div
                                class="flex size-11 shrink-0 items-center justify-center
                                   rounded-2xl bg-cream text-terracotta"
                            >
                                <flux:icon name="book-open" class="size-6"/>
                            </div>

                            <div>
                                <h4 class="font-bold text-navy">
                                    Een digitaal boek
                                </h4>

                                <p class="mt-1 text-sm leading-relaxed text-navy/75">
                                    Bekijk jullie herinneringen samen in een digitaal boek.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Optional extras --}}
            <div class="mt-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-navy">
                            Maak het nog <span class="text-terracotta">persoonlijker</span>
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-navy/80 sm:text-base">
                            Kies zelf of je een extra herinnering wilt aankopen.
                        </p>
                    </div>

                    <span class="text-sm font-semibold text-earth">
                    Optioneel • apart te betalen
                </span>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    {{-- Video --}}
                    <div
                        class="flex items-start gap-4 rounded-2xl border border-blush
                           bg-white p-5 shadow-sm sm:p-6"
                    >
                        <div
                            class="flex size-12 shrink-0 items-center justify-center
                               rounded-2xl bg-cream text-terracotta"
                        >
                            <flux:icon name="film" class="size-6"/>
                        </div>

                        <div>
                            <h4 class="font-serif text-xl font-bold text-navy">
                                Videomontage
                            </h4>

                            <p class="mt-1 text-sm leading-relaxed text-navy/75">
                                Beleef jullie bijzondere momenten opnieuw in een persoonlijke video.
                            </p>
                        </div>
                    </div>

                    {{-- Physical book --}}
                    <div
                        class="flex items-start gap-4 rounded-2xl border border-blush
                           bg-white p-5 shadow-sm sm:p-6"
                    >
                        <div
                            class="flex size-12 shrink-0 items-center justify-center
                               rounded-2xl bg-cream text-terracotta"
                        >
                            <flux:icon name="book-open" class="size-6"/>
                        </div>

                        <div>
                            <h4 class="font-serif text-xl font-bold text-navy">
                                Fysiek boek
                            </h4>

                            <p class="mt-1 text-sm leading-relaxed text-navy/75">
                                Houd jullie verhalen vast in een boek om samen door te bladeren.
                            </p>
                        </div>
                    </div>
                </div>

                <p class="mt-4 text-sm text-navy/70">
                    De videomontage en het fysieke boek zijn niet inbegrepen in het abonnement.
                </p>
            </div>
        </div>
    </section>


    @push('page-extras')
        <!-- PRINTABLE A5 FLYER MODAL -->
        <div id="flyer-modal" x-cloak x-show="flyerOpen" @keydown.escape.window="flyerOpen = false"
             class="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div
                class="bg-white border-2 border-navy max-w-2xl w-full rounded-3xl p-4 sm:p-6 md:p-8 space-y-6 relative max-h-[90dvh] overflow-y-auto shadow-2xl">
                <button @click="flyerOpen = !flyerOpen"
                        class="absolute top-4 right-4 w-10 h-10 bg-cream border border-slate-300 rounded-full flex items-center justify-center text-navy font-bold hover:bg-blush transition-colors text-lg">
                    ✕
                </button>

                <div class="text-center space-y-2 border-b-2 border-slate-200 pb-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-earth">Promotieflyer Preview</span>
                    <h3 class="font-serif font-bold text-2xl text-navy">Momentje Infoflyer (A5 Formaatschets)</h3>
                </div>

                <div class="bg-cream border border-blush p-6 rounded-2xl space-y-6 text-black">
                    <div class="text-center border-b-2 border-blush/50 pb-4">
                        <h2 class="font-serif font-bold text-3xl text-navy">Momentje</h2>
                        <p class="text-xs text-earth font-bold uppercase tracking-wider">Warme momenten & mooie
                            herinneringen</p>
                    </div>

                    <div class="space-y-3 text-base leading-relaxed text-black">
                        <p><strong>Wilt u graag meer betekenisvolle momenten beleven met uw (klein)kinderen of
                                ouders?</strong></p>
                        <p>Momentje is een nieuw initiatief dat families helpt om boeiende gesprekken te voeren,
                            originele
                            activiteiten te ondernemen en al die herinneringen te bundelen in een prachtig
                            herinneringsboek
                            of digitale montage.</p>
                    </div>

                    <div class="bg-white p-4 rounded-xl border border-blush space-y-2 text-sm text-black">
                        <h4 class="font-bold text-navy text-base">Wat vindt u in Momentje?</h4>
                        <ul class="list-disc list-inside space-y-1 text-black">
                            <li>Leuke gespreksstarters voor familiefeestjes</li>
                            <li>Inspiratie voor activiteiten met ouders & kleinkinderen</li>
                            <li>Foto's, video's en spraakopnames op één centrale plek</li>
                            <li>Gepersonaliseerd gedrukt Momentjesboek</li>
                        </ul>
                    </div>

                    <div class="bg-white border-2 border-navy p-4 rounded-xl flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-navy text-sm">Help ons studentenproject!</p>
                            <p class="text-black">Scan de QR-code of vul de vragenlijst online in</p>
                        </div>
                        <div
                            class="w-14 h-14 bg-navy text-white font-bold text-[10px] flex items-center justify-center rounded-lg p-1 text-center">
                            [ QR CODE ]
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-3 pt-2">
                    <button @click="window.print()"
                            class="bg-navy hover:bg-[#1a273b] text-white px-6 py-3 rounded-xl font-bold text-sm">
                        🖨️ Afdrukken
                    </button>
                    <button @click="flyerOpen = !flyerOpen"
                            class="bg-terracotta hover:bg-[#a04e30] text-white px-6 py-3 rounded-xl font-bold text-sm">
                        Sluiten
                    </button>
                </div>
            </div>
        </div>

        <!-- DOCENT / ASSIGNMENT EXPLANATION MODAL POPUP -->
        <div id="docent-modal" x-cloak x-show="docentOpen" @keydown.escape.window="docentOpen = false"
             class="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div
                class="bg-white border-2 border-navy max-w-3xl w-full rounded-3xl p-4 sm:p-6 md:p-8 space-y-6 relative max-h-[90dvh] overflow-y-auto shadow-2xl">
                <button @click="docentOpen = !docentOpen"
                        class="absolute top-4 right-4 w-10 h-10 bg-cream border border-slate-300 rounded-full flex items-center justify-center text-navy font-bold hover:bg-blush transition-colors text-lg">
                    ✕
                </button>

                <div class="border-b-2 border-slate-200 pb-4">
                    <span
                        class="text-xs font-bold uppercase tracking-widest text-earth">Cursusevaluatie & Opdracht</span>
                    <h3 class="font-serif font-bold text-2xl md:text-3xl text-navy">Landing Page Analyse &
                        Strategie</h3>
                    <p class="text-sm font-bold text-black pt-1">Verplichte verantwoording voor het opleidingsonderdeel
                        Ondernemerschap</p>
                </div>

                <div class="space-y-6 text-base text-black leading-relaxed">

                    <div class="bg-cream border border-blush p-6 rounded-2xl space-y-3">
                        <h4 class="font-serif font-bold text-navy text-lg">1. Kanaalstrategie: Hoe sturen we bezoekers
                            naar
                            de landing page?</h4>
                        <ul class="list-disc list-inside space-y-2 text-black">
                            <li><strong>Offline Flyers:</strong> Verspreiding van fysieke A5-flyers bij lokale bakkers,
                                zorgcentra, bibliotheken en seniorenverenigingen (zoals Okra en Ferm) voorzien van een
                                directe QR-code.
                            </li>
                            <li><strong>Social Media Campaigns (Meta & Google Ads):</strong> Doelgerichte advertenties
                                op
                                Facebook en Instagram gericht op volwassen kinderen van 40-60 jaar in Vlaanderen met
                                interesse in familie, mantelzorg en cadeaus.
                            </li>
                            <li><strong>WhatsApp-netwerk & Mond-tot-mond:</strong> Directe deling in
                                familie-WhatsAppgroepen
                                en via ambassadeurs en proefpersonen uit de interviews (zoals Sofie).
                            </li>
                        </ul>
                    </div>

                    <div class="bg-cream border border-blush p-6 rounded-2xl space-y-3">
                        <h4 class="font-serif font-bold text-navy text-lg">2. Engagement Metrics: Hoe meten we
                            betrokkenheid
                            & interesse?</h4>
                        <ul class="list-disc list-inside space-y-2 text-black">
                            <li><strong>Conversie naar Enquête (Click-through Rate):</strong> Het aantal bezoekers dat
                                doorklikt op de knop "Open de Google Enquête".
                            </li>
                            <li><strong>Inschrijvingen (Lead Capture Rate):</strong> Het aantal ingevulde formulieren in
                                de
                                "Blijf op de hoogte" sectie.
                            </li>
                            <li><strong>Voorkeursanalyse:</strong> De verhouding tussen de keuzes van bezoekers voor een
                                gedrukt Momentjesboek versus een digitale montage.
                            </li>
                            <li><strong>Interacties:</strong> Het aantal keren dat bezoekers doorklikken op de
                                interactieve
                                gespreksstarter of de flyer-modal openen.
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white border-2 border-navy p-6 rounded-2xl space-y-3">
                        <h4 class="font-serif font-bold text-navy text-lg">3. Verplichte Elementen Controlelijst</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-bold text-black">
                            <div class="flex items-center gap-2">
                                <span class="text-terracotta text-lg">✓</span>
                                <span>Compelling Headline: Aanwezig</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-terracotta text-lg">✓</span>
                                <span>Short Description: Aanwezig</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-terracotta text-lg">✓</span>
                                <span>Call-to-Action Buttons: Aanwezig</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-terracotta text-lg">✓</span>
                                <span>Contact & Sign-up Form: Aanwezig</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="flex justify-end pt-2">
                    <button @click="docentOpen = !docentOpen"
                            class="bg-navy hover:bg-[#1a273b] text-white px-8 py-3.5 rounded-xl font-bold text-base">
                        Sluiten
                    </button>
                </div>
            </div>
        </div>

        <div x-cloak x-show="ideaOpen" @keydown.escape.window="ideaOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true"
             aria-label="Stuur dit idee via mail">
            <div @click.outside="ideaOpen = false"
                 class="w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-3xl bg-white p-5 sm:p-8">
                <div class="space-y-5">
                    <flux:heading size="lg">Stuur dit idee via mail</flux:heading>
                    <p x-text="ideaText"></p>
                    <p class="text-sm">Je e-mailprogramma opent met dit idee. Kies daar zelf een ontvanger.</p>
                    <flux:button variant="primary"
                                 x-on:click="window.location.href = 'mailto:?subject=' + encodeURIComponent(ideaType + ' van Momentje') + '&body=' + encodeURIComponent(ideaText); ideaOpen = false">
                        Open e-mail
                    </flux:button>
                </div>
            </div>
        </div>
    @endpush


</x-layouts::momentje>
