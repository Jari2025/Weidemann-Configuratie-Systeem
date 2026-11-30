
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
        }
            [x-cloak] {
        display: none !important;
    }
    @font-face {
        font-family: 'HelveticaNeueBlack';
        src: url('{{ asset('fonts/helvetica-neue/HelveticaNeueLTStd-BlkEx-BF6a4c33b80abf0.otf') }}') format('opentype');
        font-weight: 900;
        font-style: normal;
        font-display: swap;
    }

    .helvetica-black {
        font-family: 'HelveticaNeueBlack', sans-serif;
        font-weight: 900;
    }
    </style>
</head>

<body class="p-0">

    <header class="sticky top-0 z-50 bg-white shadow-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <img class="h-auto w-40 sm:w-48 lg:w-60"
                 src="../../../images/weidemann-logo.png"
                 alt="Weidemann Logo">

            <nav class="hidden lg:block" aria-label="Hoofdnavigatie">
                <ul class="flex items-center gap-7 list-none">
                    <li><a href="#" class="text-black no-underline whitespace-nowrap">Machines <i class="fa-solid fa-caret-down"></i></a></li>
                    <li><a href="#" class="text-black no-underline whitespace-nowrap">Oplossingen <i class="fa-solid fa-caret-down"></i></a></li>
                    <li><a href="#" class="text-black no-underline whitespace-nowrap">Elektrisch</a></li>
                    <li><a href="#" class="text-black no-underline whitespace-nowrap">Over ons</a></li>
                    <li><a href="#" class="text-black no-underline whitespace-nowrap">Service</a></li>
                </ul>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <button type="button" class="cursor-pointer border border-black p-2.5 rounded-[5px]" aria-label="Zoeken">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <a href="#" class="whitespace-nowrap text-white bg-[#bf0000] text-sm lg:text-base px-3 py-3 rounded-[5px] font-black tracking-tight hover:bg-red-800">
                    Offerte aanvragen
                    <i class="fa-solid fa-angle-right"></i>
                </a>
            </div>

            <details class="relative lg:hidden">
                <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-md border border-gray-300" aria-label="Menu openen">
                    <i class="fa-solid fa-bars text-xl"></i>
                </summary>
                <nav class="absolute right-0 top-13 w-64 rounded-md border border-gray-200 bg-white p-4 shadow-lg" aria-label="Mobiele navigatie">
                    <ul class="flex flex-col gap-4 list-none">
                        <li><a href="#" class="text-black no-underline">Machines</a></li>
                        <li><a href="#" class="text-black no-underline">Oplossingen</a></li>
                        <li><a href="#" class="text-black no-underline">Elektrisch</a></li>
                        <li><a href="#" class="text-black no-underline">Over ons</a></li>
                        <li><a href="#" class="text-black no-underline">Service</a></li>
                        <li class="md:hidden"><a href="#" class="inline-block text-white bg-[#bf0000] px-3 py-2 rounded-[5px] font-bold">Offerte aanvragen</a></li>
                    </ul>
                </nav>
            </details>
        </div>
    </header>

    <div class="bg-gray-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <p class="text-sm text-gray-400 sm:text-base">
                Home <i class="fa-solid fa-caret-right"></i> Offerte aanvraag
            </p>

            <h1 class="mt-4 text-3xl helvetica-black sm:text-3xl lg:text-4xl">
                Offerte aanvraag
            </h1>

            <p class="mt-4 max-w-3xl text-gray-500">
                Vul het formulier in en we nemen zo snel mogelijk contact met je op over je offerteaanvraag.
            </p>
        </div>
    </div>

    <div class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">

        <h2 class="text-2xl helvetica-black">
            Jouw gegevens
        </h2>

        <br>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-6">

            <div>
                <p class="text-gray-700 text-base font-normal mb-2">
                    Naam
                </p>

                <input type="text" placeholder="Naam"   class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <p class="text-gray-700 text-base font-normal mb-2">
                    Bedrijfsnaam
                    <span class="text-gray-400">(optioneel)</span>
                </p>

                <input type="text" placeholder="Bedrijfsnaam" class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <p class="text-gray-700 text-base font-normal mb-2">
                    E-mailadres
                </p>

                <input type="email" placeholder="E-mailadres" class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <p class="text-gray-700 text-base font-normal mb-2">
                    Telefoonnummer
                    <span class="text-gray-400">(optioneel)</span>
                </p>

                <input type="tel" placeholder="Telefoonnummer" class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

        </div>

        <br><br>

        <h2 class="text-2xl helvetica-black">
            Machine en wensen
        </h2>

        <br>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div>
                <p class="text-gray-700 text-base font-normal mb-2">
                    Machines
                    <span class="text-gray-400">(optioneel)</span>
                </p>

                <select class="border border-gray-300 rounded-md p-2 w-full text-sm bg-white">
                    <option value="weidemann">Weidemann 2060</option>
                    <option value="wacker">Weidemann 2060T</option>
                    <option value="giant">Weidemann 2090 Nieuw!</option>
                </select>
            </div>

            <div class="flex items-center gap-3 rounded-md border border-gray-300 p-3">

                <img src="../../../images/machines/Wielladers/Weidemann-2060.webp" alt="Weidemann 2060" class="h-20 w-32 max-w-[40%] rounded-md object-contain">
                    <div>
                        <h2 class="text-lg text-red-700 font-bold mb-1 uppercase">Hoftracs</h2>
                        <h2 class="text-xl font-bold">Weidemann 2060</h2>
                    </div>

            </div>
        </div>

        <br><br>

        
<div
    x-data="{
        categories: [
            {
                id: 'banden',
                name: 'Banden',
                image: 'banden/banden.webp',
                options: ['AS-profiel', 'Grasbanden', 'Industriebanden', 'Luchtbanden']
            },
            {
                id: 'bakken',
                name: 'Bakken',
                image: 'bakken/volume-bak-rond.webp',
                options: ['Volume Bak Rond']
            },
            {
                id: 'schuivers',
                name: 'Schuivers',
                image: 'schuivers/voerschuif.webp',
                options: ['Voerschuif']
            },
            {
                id: 'maaiers',
                name: 'Maaiers',
                image: 'maaiers/klepel-maaier.webp',
                options: ['Klepel Maaier']
            },
            {
                id: 'grijpers',
                name: 'Grijpers',
                image: 'grijpers/krokodillenbek-klein.webp',
                options: ['Krokodillenbek Klein']
            },
            {
                id: 'boren',
                name: 'Boren',
                image: 'boren/grondboor.webp',
                options: ['Grondboor']
            },
            {
                id: 'bezems',
                name: 'Bezems',
                image: 'bezems/veegmachine-type-30.webp',
                options: ['Veegmachine Type 30']
            },
            {
                id: 'borstels',
                name: 'Borstels',
                image: null,
                options: []
            },
            {
                id: 'diverse',
                name: 'Diverse',
                image: 'diverse/sneeuwfrees.webp',
                options: ['Sneeuwfrees']
            },
            {
                id: 'klemmen',
                name: 'Klemmen',
                image: 'klemmen/rondebalen-stapelaar.webp',
                options: ['Rondebalen Stapelaar']
            },
            {
                id: 'strooiers',
                name: 'Strooiers',
                image: 'strooiers/instrooier.webp',
                options: ['Instrooier']
            },
            {
                id: 'vorken',
                name: 'Vorken',
                image: 'vorken/palletvork.webp',
                options: ['Palletvork']
            }
        ],

        selected: {},
        editing: [],
        active: null,

        open(category) {
            this.active = category;
            this.editing = [...(this.selected[category.id] || [])];
        },

        save() {
            this.selected[this.active.id] = [...this.editing];
            this.active = null;
        }
    }"
    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
>

    <!-- Categoriekaarten -->
    <template x-for="category in categories" :key="category.id">
        <button
            type="button"
            @click="open(category)"
            class="border-2 rounded-md p-4 border-gray-300
                   flex flex-col items-center text-gray-700
                   hover:border-[#bf0000] hover:shadow-md
                   transition text-left w-full"
        >
            <h2 class="text-xl font-bold mb-3"
                x-text="category.name"></h2>

            <div class="h-28 flex items-center justify-center">
                <template x-if="category.image">
                    <img
                        :src="'/images/aanbouwdelen/' + category.image"
                        :alt="category.name"
                        class="max-h-28 max-w-full object-contain"
                    >
                </template>

                <template x-if="!category.image">
                    <span class="text-gray-400 text-sm">
                        Geen afbeelding
                    </span>
                </template>
            </div>

            <div class="mt-3 w-full">
                <p class="text-sm text-gray-500 mb-2">
                    Geselecteerde opties:
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        x-for="option in (selected[category.id] || [])"
                        :key="option"
                    >
                        <span
                            class="bg-red-50 text-red-700 px-2 py-1 rounded text-xs"
                            x-text="option"
                        ></span>
                    </template>

                    <span
                        x-show="!selected[category.id]?.length"
                        class="text-xs text-gray-400"
                    >
                        Nog niets geselecteerd
                    </span>
                </div>
            </div>
        </button>
    </template>

    <!-- Pop-up -->
    <div
        x-show="active !== null"
        x-cloak
        @click.self="active = null"
        @keydown.escape.window="active = null"
        class="fixed inset-0 z-[100] bg-black/50
               flex items-center justify-center p-4"
    >
        <div
            x-show="active !== null"
            x-transition
            class="bg-white rounded-lg shadow-xl
                   w-full max-w-2xl max-h-[85vh]
                   overflow-y-auto"
        >

            <div class="flex justify-between items-center
                        p-5 border-b">

                <h2 class="text-2xl font-bold"
                    x-text="active?.name + ' kiezen'">
                </h2>

                <button
                    type="button"
                    @click="active = null"
                    class="text-2xl text-gray-500 hover:text-black"
                >
                    &times;
                </button>
            </div>

            <!-- Opties -->
            <div class="p-6">

                <p class="text-gray-500 mb-5">
                    Selecteer de gewenste aanbouwdelen.
                </p>

                <template x-if="active?.options.length">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <template
                            x-for="option in active.options"
                            :key="option"
                        >
                            <label
                                class="flex items-center gap-3
                                       border rounded-md p-4
                                       cursor-pointer hover:border-[#bf0000]"
                                :class="editing.includes(option)
                                    ? 'border-[#bf0000] bg-red-50'
                                    : 'border-gray-300'"
                            >
                                <input
                                    type="checkbox"
                                    :value="option"
                                    x-model="editing"
                                    class="w-5 h-5 accent-red-700"
                                >

                                <span x-text="option"
                                      class="font-medium">
                                </span>
                            </label>
                        </template>

                    </div>
                </template>

                <template x-if="!active?.options.length">
                    <p class="text-gray-400">
                        Er zijn nog geen opties beschikbaar voor deze categorie.
                    </p>
                </template>

            </div>

            <!-- Footer -->
            <div class="flex justify-between items-center
                        gap-3 p-5 border-t">

                <button
                    type="button"
                    @click="editing = []"
                    class="text-gray-500 hover:text-red-700"
                >
                    Selectie wissen
                </button>

                <div class="flex gap-2">

                    <button
                        type="button"
                        @click="active = null"
                        class="border rounded-md px-5 py-2"
                    >
                        Annuleren
                    </button>

                    <button
                        type="button"
                        @click="save()"
                        class="bg-[#bf0000] hover:bg-red-800
                               text-white rounded-md px-6 py-2 font-bold"
                    >
                        Opslaan
                    </button>

                </div>
            </div>

        </div>
    </div>

</div>


        <br><br>
        <h2 class="text-2xl helvetica-black"> Kleur</h2>
        <label class="text-normal  mb-3">
            Kies een kleur voor uw machine
        </label>
        <input type="color" id="favcolor" name="favcolor" value="#ff0000">

        <br><br><br>

        <h2 class="text-2xl helvetica-black">
            Overige opties
        </h2>
        <p class="text-normal  mb-3">
            Selecteer de overige opties die je graag wilt toevoegen aan je machine.
        </p>
        <form class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-8">
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option1" name="option1" value="option1" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 1</span>
            </label>
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option2" name="option2" value="option2" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 2</span>
            </label>
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option3" name="option3" value="option3" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 3</span>
            </label>
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option4" name="option4" value="option4" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 4</span>
            </label>
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option5" name="option5" value="option5" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 5</span>
            </label>
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option6" name="option6" value="option6" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 6</span>
            </label>
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option7" name="option7" value="option7" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 7</span>
            </label>
            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">
                <input type="checkbox" id="option8" name="option8" value="option8" class="w-5 h-5 accent-white cursor-pointer">

                <span class="select-none"> Optie 8</span>
            </label>
        </form><br><br> 

         <div class="bericht">
            <h2 class="text-2xl helvetica-black">Bericht</h2>
            <textarea class="mt-3 h-50 w-full resize-y rounded-lg border border-gray-300 p-3 text-gray-800 outline-none placeholder:text-gray-400 focus:border-gray-400" placeholder="Waarmee kunnen we je helpen?"></textarea>
        </div><br>
        <div class="prijs">
            <h2 class="text-2xl helvetica-black">Totaal prijs: <i class="fa-sharp fa-solid fa-euro-sign"></i>(prijs komt later door de back-end)</h2>
        </div>

    </div>

    <section class="bg-gray-100 mt-16 py-12 px-8">

    <div class="max-w-5xl mx-auto">

        <div class="text-center mb-8">
            <h2 class="text-3xl helvetica-black text-gray-900 mb-3">
                Liever direct contact?
            </h2>

            <p class="text-gray-500 text-base">
                Neem gerust contact met ons op via telefoon of e-mail.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <!-- Telefoon -->
            <div class="bg-white border border-gray-200 rounded-lg p-6 flex items-center gap-5 shadow-sm">

                <div class="bg-red-100 text-[#bf0000] rounded-full w-14 h-14 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-phone text-xl"></i>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">
                        Bel of mail ons
                    </h3>

                    <a href="tel:0321322427"
                       class="text-[#bf0000] font-bold text-xl hover:text-red-800 transition">
                        0321-322427
                    </a>

                    <p class="text-sm text-gray-500 mt-2">
                        Maandag t/m vrijdag van 08:00 - 17:00 uur
                    </p>
                </div>

            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-6 flex items-center gap-5 shadow-sm">

                <div class="bg-red-100 text-[#bf0000] rounded-full w-14 h-14 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-envelope text-xl"></i>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">
                        Stuur ons een e-mail
                    </h3>

                    <a href="mailto:info@weidemann.nl"
                       class="text-[#bf0000] font-bold text-xl hover:text-red-800 transition">
                        info@weidemann.nl
                    </a>

                    <p class="text-sm text-gray-500 mt-2">
                        We helpen je graag verder!
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>
    <footer class="mt-10 border-t border-gray-300 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-5">
            <div class="sm:col-span-2 lg:col-span-1">
                <img class="w-40" src="../../../images/weidemann-logo.png" alt="Weidemann Logo">
            </div>

            <div class="flex flex-col gap-2">
                <h3 class="helvetica-black text-red-700">Machines</h3>
                <a href="#" class="text-gray-700 hover:text-red-700">Hoftracks</a>
                <a href="#" class="text-gray-700 hover:text-red-700">Telescoopladers</a>
                <a href="#" class="text-gray-700 hover:text-red-700">Wielladers</a>
                <a href="#" class="text-gray-700 hover:text-red-700">Verreikers</a>
            </div>

            <div class="flex flex-col gap-2">
                <h3 class="helvetica-black text-red-700">Oplossingen</h3>
                <a href="#" class="text-gray-700 hover:text-red-700">Melkveehouderij</a>
                <a href="#" class="text-gray-700 hover:text-red-700">Vleesveehouderij</a>
                <a href="#" class="text-gray-700 hover:text-red-700">Tuinbouw / Kassen</a>
                <a href="#" class="text-gray-700 hover:text-red-700">Grondverzet en erf</a>
            </div>

            <div class="flex flex-col gap-2">
                <h3 class="helvetica-black text-red-700">Over Weidemann</h3>
                <a href="#" class="text-gray-700 hover:text-red-700">Over ons</a>
            </div>

            <div class="flex flex-col gap-2">
                <h3 class="helvetica-black text-red-700">Service &amp; Support</h3>
                <a href="#" class="text-gray-700 hover:text-red-700">Service &amp; Support</a>
            </div>
        </div>
    </footer>

<div class="bg-stone-900 text-gray-300 px-8 py-8">

    <div class="max-w-5xl mx-auto">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            <div>
                <h3 class="text-white helvetica-black text-lg mb-3">
                    Weidemann Nederland
                </h3>

                <p class="text-sm leading-6">
                    De Kolk 6<br>
                    8255 PD Swifterbant
                </p>
            </div>

            <div>
                <h3 class="text-white font-bold text-lg mb-3">
                    Openingstijden
                </h3>

                <p class="text-sm leading-6">
                    Ma - Vr: 08:00 - 17:00<br>
                    Overig op afspraak
                </p>
            </div>

            <div>
                <h3 class="text-white font-bold text-lg mb-3">
                    Contact
                </h3>

                <a href="tel:0321322427"
                   class="text-white font-bold text-lg hover:text-red-500 transition">
                    <i class="fa-solid fa-phone text-[#bf0000] mr-2"></i>
                    0321-322427
                </a>
            </div>

            <div>
                <h3 class="text-white font-bold text-lg mb-3">
                    Bedrijfsgegevens
                </h3>

                <p class="text-sm leading-6">
                    KvK: 39049213
                </p>
            </div>

        </div>

        <div class="border-t border-gray-700 mt-8 pt-5 flex flex-col md:flex-row justify-between items-center gap-4">

            <p class="text-sm text-gray-400">
                © 2026 Weidemann Nederland
            </p>

            <div class="flex flex-wrap justify-center gap-5 text-sm">

                <a href="https://weidemann.nl/privacyverklaring"
                   class="hover:text-white transition">
                    Privacyverklaring
                </a>

                <a href="https://weidemann.nl/disclaimer"
                   class="hover:text-white transition">
                    Disclaimer
                </a>

                <a href="https://weidemann.nl/cookieverklaring"
                   class="hover:text-white transition">
                    Cookieverklaring
                </a>

            </div>

        </div>

    </div>

</div>

    
</body>
</html>
