
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>

<body class="configuration-page p-0">

    <header class="sticky top-0 z-50 bg-white shadow-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <img class="h-auto w-40 sm:w-48 lg:w-60"
                 src="{{ asset('images/weidemann-logo.png') }}"
                 alt="Weidemann Logo">

            <nav aria-label="Account">
                <ul class="flex items-center list-none">
                    <li><span class="text-black"><i class="fa-regular fa-user"></i> Account</span></li>
                </ul>
            </nav>
        </div>
    </header>

   <div class="bg-gray-100 px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-[76rem]">
            <p class="text-sm text-gray-400 sm:text-base">
                Home <i class="fa-solid fa-caret-right"></i> Offerte aanvraag
            </p>

            <h1 class="mt-4 text-3xl helvetica-black sm:text-3xl lg:text-4xl">
                Offerte aanvraag
            </h1>

        </div>
    </div>

    <div class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- <h2 id="customer-details" class="scroll-mt-24 text-xl helvetica-black">
            Jouw gegevens
        </h2>

        <br>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-6">

            <div>
                <label for="customer-name" class="text-gray-700 text-base font-normal mb-2 block">
                    Naam
                </label>

                <input id="customer-name" type="text" autocomplete="name" placeholder="Naam" class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <label for="customer-company" class="text-gray-700 text-base font-normal mb-2 block">
                    Bedrijfsnaam
                    <span class="text-gray-400">(optioneel)</span>
                </label>

                <input id="customer-company" type="text" autocomplete="organization" placeholder="Bedrijfsnaam" class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <label for="customer-email" class="text-gray-700 text-base font-normal mb-2 block">
                    E-mailadres
                </label>

                <input id="customer-email" type="email" autocomplete="email" placeholder="E-mailadres" class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <label for="customer-phone" class="text-gray-700 text-base font-normal mb-2 block">
                    Telefoonnummer
                    <span class="text-gray-400">(optioneel)</span>
                </label>

                <input id="customer-phone" type="tel" autocomplete="tel" placeholder="Telefoonnummer" class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

        </div>

        <br><br> --}}
        
<h2 id="machine-wishes" class="scroll-mt-24 text-xl helvetica-black mb-5">
    Machine en wensen
</h2>

<div x-data="machineConfigurator" class="machine-list space-y-4">

    <template x-for="(machine, index) in machines" :key="machine.id">

        <div
            class="machine-card border border-gray-300 rounded-lg bg-white overflow-hidden"
            :class="{ 'is-removing': machine.removing }"
        >

            <div class="flex flex-col xl:flex-row xl:items-center gap-5 p-5">

                <div class="flex items-center gap-4 xl:w-1/4 shrink-0">

                    <div class="w-28 h-24 flex items-center justify-center shrink-0">
                        <template x-if="machine.image">
                            <img
                                :src="machine.image"
                                :alt="machine.name"
                                class="machine-product-image max-h-24 max-w-full object-contain"
                                x-init="$el.complete && $el.classList.add('is-loaded')"
                                @load="$el.classList.add('is-loaded')"
                                x-on:error="$el.classList.add('is-loaded')"
                            >
                        </template>

                        <template x-if="!machine.image">
                            <span class="text-xs text-gray-400">
                                Geen afbeelding
                            </span>
                        </template>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Machine <span x-text="index + 1"></span>
                        </p>

                        <p
                            class="mt-1 text-sm font-bold uppercase text-red-700"
                            x-text="machine.type"
                        ></p>

                        <h3
                            class="text-lg font-bold text-gray-900"
                            x-text="machine.name"
                        ></h3>
                    </div>

                </div>

                <div class="grid flex-1 min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                    <section class="min-w-0 rounded-lg border border-gray-200 bg-gray-50 p-3">
                        <h4 class="mb-3 flex items-center gap-2 text-sm font-bold text-gray-800">
                            <i class="fa-solid fa-puzzle-piece text-[#bf0000]"></i>
                            Gekozen aanbouwdelen
                        </h4>

                        <div class="flex flex-col gap-3">
                            <template
                                x-for="category in selectedAttachments(machine)"
                                :key="category.id"
                            >
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="text-xs font-semibold text-gray-600"
                                        x-text="category.name + ':'"
                                    ></span>

                                    <template
                                        x-for="attachment in machine.selected[category.id]"
                                        :key="attachment"
                                    >
                                        <span
                                            class="rounded-full border border-red-200 bg-white px-2.5 py-1 text-xs font-medium text-red-800"
                                            x-text="attachment"
                                        ></span>
                                    </template>
                                </div>
                            </template>

                            <p
                                x-show="selectedAttachments(machine).length === 0"
                                class="text-sm text-gray-400"
                            >
                                Nog geen aanbouwdelen gekozen
                            </p>
                        </div>
                    </section>

                    <section class="min-w-0 rounded-lg border border-gray-200 bg-gray-50 p-3">
                        <h4 class="mb-3 flex items-center gap-2 text-sm font-bold text-gray-800">
                            <i class="fa-solid fa-list-check text-[#bf0000]"></i>
                            Gekozen opties
                        </h4>

                        <div class="flex flex-wrap gap-2">
                            <template
                                x-for="option in selectedOptions(machine)"
                                :key="option"
                            >
                                <span
                                    class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-800"
                                    x-text="option"
                                ></span>
                            </template>

                            <p
                                x-show="selectedOptions(machine).length === 0"
                                class="text-sm text-gray-400"
                            >
                                Nog geen opties gekozen
                            </p>
                        </div>
                    </section>

                    <section class="min-w-0 rounded-lg border border-gray-200 bg-gray-50 p-3">
                        <h4 class="mb-3 flex items-center gap-2 text-sm font-bold text-gray-800">
                            <i class="fa-solid fa-palette text-[#bf0000]"></i>
                            Gekozen kleuren
                        </h4>

                        <div class="flex flex-col gap-2">
                            <div class="min-w-0 rounded-md border border-gray-200 bg-white p-2">
                                <span class="mb-1 block text-xs font-medium text-gray-600">Bestuurderscabine</span>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="h-6 w-6 shrink-0 rounded-full border border-gray-300 shadow-sm"
                                        :style="'background-color: ' + machine.cabFrameColor"
                                        role="img"
                                        :aria-label="'Bestuurderscabineframe ' + machine.cabFrameColor"
                                    ></span>
                                    <span
                                        class="font-mono text-sm font-semibold uppercase text-gray-700"
                                        x-text="machine.cabFrameColor"
                                    ></span>
                                </div>
                            </div>

                            <div class="min-w-0 rounded-md border border-gray-200 bg-white p-2">
                                <span class="mb-1 block text-xs font-medium text-gray-600">Chassis</span>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="h-6 w-6 shrink-0 rounded-full border border-gray-300 shadow-sm"
                                        :style="'background-color: ' + machine.bodyColor"
                                        role="img"
                                        :aria-label="'Chassis, body en buitenkant ' + machine.bodyColor"
                                    ></span>
                                    <span
                                        class="font-mono text-sm font-semibold uppercase text-gray-700"
                                        x-text="machine.bodyColor"
                                    ></span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section
                        x-show="machine.note.trim().length > 0"
                        class="min-w-0 rounded-lg border border-amber-200 bg-amber-50 p-3 sm:col-span-2 xl:col-span-3"
                    >
                        <h4 class="mb-2 flex items-center gap-2 text-sm font-bold text-gray-800">
                            <i class="fa-solid fa-note-sticky text-amber-700"></i>
                            Notitie
                        </h4>
                        <p
                            class="whitespace-pre-wrap break-words text-sm text-gray-700"
                            x-text="machine.note"
                        ></p>
                    </section>

                </div>

                <div class="flex items-center gap-2 xl:shrink-0">

                    <button
                        type="button"
                        @click="machine.expanded = !machine.expanded"
                        :aria-expanded="machine.expanded"
                        :aria-controls="'machine-configuration-' + machine.id"
                        :data-machine-toggle="machine.id"
                        class="flex-1 xl:flex-none bg-[#bf0000] hover:bg-red-800 text-white font-bold px-5 py-3 rounded-md transition"
                    >
                        <span x-show="!machine.expanded">
                            Configureren
                            <i class="fa-solid fa-angle-down ml-2"></i>
                        </span>

                        <span x-show="machine.expanded">
                            Inklappen
                            <i class="fa-solid fa-angle-up ml-2"></i>
                        </span>
                    </button>

                    <button
                        type="button"
                        x-show="machines.length > 1"
                        @click="requestMachineRemoval(machine.id, $event)"
                        :id="'delete-machine-' + machine.id"
                        class="border border-gray-300 rounded-md p-3 text-gray-500 hover:text-red-700 hover:border-red-700"
                        :aria-label="'Verwijder ' + machine.name"
                    >
                        <i class="fa-solid fa-trash"></i>
                    </button>

                </div>

            </div>

            <div
                :id="'machine-configuration-' + machine.id"
                class="machine-accordion"
                :class="{ 'is-open': machine.expanded }"
                :inert="!machine.expanded"
                :aria-hidden="!machine.expanded"
            >
                <div class="machine-accordion__inner border-t border-gray-200 bg-gray-50 p-5">

                <div class="mb-6">

                    <label
                        :for="'machine-model-' + machine.id"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Machine selecteren
                    </label>

                    <select
                        :id="'machine-model-' + machine.id"
                        x-model="machine.model"
                        @change="updateMachine(machine)"
                        class="border border-gray-300 rounded-md p-3 w-full bg-white text-sm"
                    >
                        <optgroup label="Hoftracs">
                            <template
                                x-for="option in machineOptionsForType('Hoftracs')"
                                :key="option.value"
                            >
                                <option
                                    :value="option.value"
                                    x-text="option.name"
                                ></option>
                            </template>
                        </optgroup>

                        <optgroup label="Telescopladers">
                            <template
                                x-for="option in machineOptionsForType('Telescopladers')"
                                :key="option.value"
                            >
                                <option
                                    :value="option.value"
                                    x-text="option.name"
                                ></option>
                            </template>
                        </optgroup>

                        <optgroup label="Verreikers">
                            <template
                                x-for="option in machineOptionsForType('Verreikers')"
                                :key="option.value"
                            >
                                <option
                                    :value="option.value"
                                    x-text="option.name"
                                ></option>
                            </template>
                        </optgroup>

                        <optgroup label="Wielladers">
                            <template
                                x-for="option in machineOptionsForType('Wielladers')"
                                :key="option.value"
                            >
                                <option
                                    :value="option.value"
                                    x-text="option.name"
                                ></option>
                            </template>
                        </optgroup>
                    </select>

                </div>

                <h3 class="text-lg font-bold mb-4">
                    Aanbouwdelen kiezen
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">

                    <template
                        x-for="category in categories"
                        :key="category.id"
                    >

                        <button
                            type="button"
                            @click="openCategory(machine, category, $event)"
                            :id="'category-trigger-' + machine.id + '-' + category.id"
                            class="attachment-category-card border-2 rounded-md p-4 border-gray-300 flex flex-col items-center text-gray-700 hover:border-[#bf0000] hover:shadow-md transition text-left w-full bg-white"
                        >

                            <h4
                                class="text-lg font-bold mb-3"
                                x-text="category.name"
                            ></h4>

                            <div class="h-28 flex items-center justify-center">

                                <template x-if="category.image">
                                    <img
                                        :src="'/images/aanbouwdelen/' + category.image"
                                        :alt="category.name"
                                        class="machine-product-image max-h-28 max-w-full object-contain"
                                        x-init="$el.complete && $el.classList.add('is-loaded')"
                                        @load="$el.classList.add('is-loaded')"
                                        x-on:error="$el.classList.add('is-loaded')"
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
                                        x-for="option in (machine.selected[category.id] || [])"
                                        :key="option"
                                    >
                                        <span
                                            class="bg-red-50 text-red-700 px-2 py-1 rounded text-xs"
                                            x-text="option"
                                        ></span>
                                    </template>

                                    <span
                                        x-show="!(machine.selected[category.id] || []).length"
                                        class="text-xs text-gray-400"
                                    >
                                        Nog niets geselecteerd
                                    </span>

                                </div>

                                </div>
                            </div>

                        </button>

                    </template>

                </div>

                <div class="mt-8">

                    <h3 class="text-lg font-bold mb-2">
                        Kleuren
                    </h3>

                    <p class="text-sm text-gray-600 mb-3">
                        Kies apart de kleuren voor het bestuurderscabineframe en de buitenkant van uw machine.
                    </p>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Bestuurderscabineframe
                            <input
                                type="color"
                                x-model="machine.cabFrameColor"
                                class="h-12 w-16 cursor-pointer rounded-md border border-gray-300 bg-white p-1"
                            >
                        </label>

                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Chassis/body/buitenkant
                            <input
                                type="color"
                                x-model="machine.bodyColor"
                                class="h-12 w-16 cursor-pointer rounded-md border border-gray-300 bg-white p-1"
                            >
                        </label>
                    </div>

                </div>

                <div class="mt-8">

                    <h3 class="text-lg font-bold mb-2">
                        Overige opties
                    </h3>

                    <p class="text-sm text-gray-600 mb-4">
                        Selecteer de overige opties die je graag wilt toevoegen aan je machine.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

                        <template x-for="number in 8" :key="number">

                            <label class="flex items-center gap-3 bg-[#bf0000] text-white text-base font-bold p-4 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">

                                <input
                                    type="checkbox"
                                    :value="'Optie ' + number"
                                    x-model="machine.extraOptions"
                                    class="w-5 h-5 cursor-pointer"
                                >

                                <span>
                                    Optie <span x-text="number"></span>
                                </span>

                            </label>

                        </template>

                    </div>

                </div>

                <div class="mt-8">
                    <label
                        :for="'machine-note-' + machine.id"
                        class="mb-2 block text-lg font-bold text-gray-900"
                    >
                        Notitie
                    </label>
                    <p class="mb-3 text-sm text-gray-600">
                        Voeg een notitie toe voor deze machine.
                    </p>
                    <textarea
                        :id="'machine-note-' + machine.id"
                        x-model="machine.note"
                        rows="3"
                        placeholder="Ik zou dit graag zo willen..."
                        class="w-full resize-none rounded-md border border-gray-300 bg-white p-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#bf0000] focus:outline-none focus:ring-1 focus:ring-[#bf0000]"
                    ></textarea>
                </div>

                <div class="mt-6 flex justify-end">

                    <button
                        type="button"
                        @click="saveConfiguration(machine)"
                        class="bg-[#bf0000] text-white font-bold px-6 py-3 rounded-md hover:bg-red-800 transition"
                    >
                        Configuratie opslaan
                        <i class="fa-solid fa-check ml-2"></i>
                    </button>

                </div>

            </div>

        </div>

    </template>

    <div
        x-show="deleteConfirmationOpen"
        x-cloak
        x-transition.opacity
        @click.self="closeMachineDeleteConfirmation()"
        @keydown.escape.window="closeMachineDeleteConfirmation()"
        class="fixed inset-0 z-[110] flex items-center justify-center bg-black/50 p-4"
    >
        <div
            id="delete-machine-dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-machine-title"
            @keydown.tab="trapDialogFocus($event, 'delete-machine-dialog')"
            x-show="deleteConfirmationOpen"
            x-transition
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
        >
            <div class="mb-4 flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-[#bf0000]">
                    <i class="fa-solid fa-trash"></i>
                </span>

                <div>
                    <h2 id="delete-machine-title" class="text-lg font-bold text-gray-900">
                        <span x-text="pendingMachineName()"></span> verwijderen?
                    </h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Weet je zeker dat je deze machine wilt verwijderen? Dit kan niet ongedaan worden gemaakt.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    @click="closeMachineDeleteConfirmation()"
                    id="cancel-machine-removal"
                    class="rounded-md border border-gray-300 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-50"
                >
                    Annuleren
                </button>
                <button
                    type="button"
                    @click="confirmMachineRemoval()"
                    class="rounded-md bg-[#bf0000] px-4 py-2 font-semibold text-white hover:bg-red-800"
                >
                    Verwijderen
                </button>
            </div>
        </div>
    </div>

    <button
        type="button"
        @click="addMachine()"
        id="add-machine"
        class="w-full border-2 border-dashed border-gray-400 hover:border-[#bf0000] hover:text-[#bf0000] rounded-lg p-5 text-gray-600 font-bold transition"
    >
        <i class="fa-solid fa-plus mr-2"></i>
        Machine toevoegen
    </button>

    <div
        x-show="activeCategory !== null"
        x-cloak
        x-transition.opacity
        @click.self="closeCategory()"
        @keydown.escape.window="closeCategory()"
        class="fixed inset-0 z-[100] bg-black/50 flex items-center justify-center p-4"
    >

        <div
            id="category-options-dialog"
            x-show="activeCategory !== null"
            x-transition
            role="dialog"
            aria-modal="true"
            aria-labelledby="category-dialog-title"
            @keydown.tab="trapDialogFocus($event, 'category-options-dialog')"
            class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[85vh] overflow-y-auto"
        >

            <div class="flex justify-between items-center p-5 border-b">

                <h2
                    id="category-dialog-title"
                    class="text-xl font-bold"
                    x-text="activeCategory?.name + ' kiezen'"
                ></h2>

                <button
                    type="button"
                    @click="closeCategory()"
                    id="category-dialog-close"
                    aria-label="Categorievenster sluiten"
                    class="flex h-11 w-11 items-center justify-center rounded-full text-2xl text-gray-500 hover:bg-gray-100 hover:text-black"
                >
                    &times;
                </button>

            </div>

            <div class="p-6">

                <p class="text-gray-500 mb-5">
                    Selecteer de gewenste aanbouwdelen.
                </p>

                <template x-if="activeCategory?.options.length">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <template
                            x-for="option in activeCategory.options"
                            :key="option"
                        >

                            <label
                                class="flex items-center gap-3 border rounded-md p-4 cursor-pointer hover:border-[#bf0000]"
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

                                <span
                                    x-text="option"
                                    class="font-medium"
                                ></span>

                            </label>

                        </template>

                    </div>

                </template>

                <template x-if="!activeCategory?.options.length">

                    <p class="text-gray-400">
                        Er zijn nog geen opties beschikbaar voor deze categorie.
                    </p>

                </template>

            </div>

            <div class="flex justify-between items-center gap-3 p-5 border-t">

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
                        @click="closeCategory()"
                        class="border rounded-md px-5 py-2"
                    >
                        Annuleren
                    </button>

                    <button
                        type="button"
                        @click="saveCategory()"
                        class="bg-[#bf0000] hover:bg-red-800 text-white rounded-md px-6 py-2 font-bold"
                    >
                        Opslaan
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<br>
         <div class="bericht">
            <h2 class="text-xl helvetica-black">Bericht</h2>
             <label for="request-message" class="sr-only">Bericht</label>
             <textarea id="request-message" class="mt-3 h-50 w-full resize-none rounded-lg border border-gray-300 p-3 text-gray-800 outline-none placeholder:text-gray-400 focus:border-gray-400" placeholder="Waarmee kunnen we je helpen?"></textarea>
        </div><br>
        <div class="prijs">
            <h2 class="text-xl helvetica-black">Totaal prijs: <i class="fa-sharp fa-solid fa-euro-sign"></i>(prijs komt later door de back-end)</h2>
        </div><br>
        <div class="offerte-aanvragen">
            <button type="button" class="items-center bg-[#bf0000] text-white text-base font-bold p-3 rounded-lg cursor-pointer hover:bg-red-800 transition-colors">Offerte aanvragen</button>
            <button type="button" class="items-center border-2 border-color-[#bf0000] bg-gray-100 text-[#bf0000] text-base font-bold p-3 rounded-lg cursor-pointer hover:bg-gray-200 transition-colors">Opslaan op mijn account</button>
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
    {{-- <footer class="mt-10 border-t border-gray-300 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-8 sm:grid-cols-2 lg:grid-cols-[1.55fr_repeat(4,minmax(0,1fr))]">
            <div class="sm:col-span-2 lg:col-span-1">
                <img class="block w-70" src="{{ asset('images/weidemann-logo.png') }}" alt="Weidemann Logo">
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Machines</h3>
                <a href="https://weidemann.nl/machines/hoftracs" class="text-sm text-gray-700 hover:text-red-700">Hoftracs</a>
                <a href="https://weidemann.nl/machines/telescooplader" class="text-sm text-gray-700 hover:text-red-700">Telescoopladers</a>
                <a href="https://weidemann.nl/machines/wielladers" class="text-sm text-gray-700 hover:text-red-700">Wielladers</a>
                <a href="https://weidemann.nl/machines/verreikers" class="text-sm text-gray-700 hover:text-red-700">Verreikers</a>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Oplossingen</h3>
                <a href="https://weidemann.nl/oplossingen/melkveehouderij" class="text-sm text-gray-700 hover:text-red-700">Melkveehouderij</a>
                <a href="https://weidemann.nl/oplossingen/vleesveehouderij" class="text-sm text-gray-700 hover:text-red-700">Vleesveehouderij</a>
                <a href="https://weidemann.nl/oplossingen/tuinbouw" class="text-sm text-gray-700 hover:text-red-700">Tuinbouw / Kassen</a>
                <a href="https://weidemann.nl/oplossingen/industrie" class="text-sm text-gray-700 hover:text-red-700">Grondverzet en erf</a>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Over Weidemann</h3>
                <a href="https://weidemann.nl/over-ons" class="text-sm text-gray-700 hover:text-red-700">Over Ons</a>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Service &amp; Support</h3>
                <a href="https://weidemann.nl/service-en-support" class="text-sm text-gray-700 hover:text-red-700">Service en support</a>
            </div>
        </div>
    </footer> --}}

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
