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
        <div class="px-4 sm:px-8 lg:px-12">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 py-1.5">
            <img class="h-auto w-48 sm:w-60 lg:w-80" width="320"
                src="{{ asset('images/weidemann-logo.png') }}"
                alt="Weidemann Logo">

            <nav aria-label="Account" class="relative" x-data="{ open: false }">
                <ul class="flex items-center list-none">
                    <li class="relative">
                        <button type="button" @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-2 text-black hover:text-[#bf0000] focus:outline-none">
                            <i class="fa-regular fa-user"></i>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>

                        <div x-show="open" x-transition style="display: none;"
                            class="absolute right-0 mt-2 w-44 rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5 z-50">


                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Uitloggen
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>
        </div>
    </header>

    <div class="bg-gray-100 px-4 py-8 sm:px-8 lg:px-12">
        <div class="mx-auto max-w-7xl">
            <p class="text-sm text-gray-400 sm:text-base">
                Home <i class="fa-solid fa-caret-right"></i> Offerte aanvraag
            </p>

            <h1 class="mt-4 text-3xl helvetica-black sm:text-3xl lg:text-4xl">
                Offerte aanvraag
            </h1>

        </div>
    </div>

    <div class="mt-10 px-4 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">

        {{-- <h2 id="customer-details" class="scroll-mt-24 text-xl helvetica-black">
            Jouw gegevens
        </h2>

        <br>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-6">

            <div>
                <label for="customer-name" class="text-gray-700 text-base font-normal mb-2 block">
                    Naam
                </label>

                <input id="customer-name" type="text" autocomplete="name" placeholder="Naam"
                    class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <label for="customer-company" class="text-gray-700 text-base font-normal mb-2 block">
                    Bedrijfsnaam
                    <span class="text-gray-400">(optioneel)</span>
                </label>

                <input id="customer-company" type="text" autocomplete="organization" placeholder="Bedrijfsnaam"
                    class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <label for="customer-email" class="text-gray-700 text-base font-normal mb-2 block">
                    E-mailadres
                </label>

                <input id="customer-email" type="email" autocomplete="email" placeholder="E-mailadres"
                    class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

            <div>
                <label for="customer-phone" class="text-gray-700 text-base font-normal mb-2 block">
                    Telefoonnummer
                    <span class="text-gray-400">(optioneel)</span>
                </label>

                <input id="customer-phone" type="tel" autocomplete="tel" placeholder="Telefoonnummer"
                    class="border border-gray-300 rounded-md text-sm p-2 w-full">
            </div>

        </div>

        <br><br> --}}

        <h2 id="machine-wishes" class="scroll-mt-24 text-xl helvetica-black mb-5">
            Machine en wensen
        </h2>

        <div x-data="machineConfigurator"
            class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start xl:grid-cols-[minmax(0,1fr)_22rem]">

        <div class="machine-list min-w-0 space-y-4">

            <template x-for="(machine, index) in machines" :key="machine.id">

                <div :id="'machine-' + machine.id"
                    class="machine-card overflow-hidden rounded-lg border bg-white transition-shadow"
                    :class="{
                        'is-removing': machine.removing,
                        'border-[#bf0000] shadow-md': machine.expanded,
                        'border-gray-300': !machine.expanded,
                    }">

                    <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">

                        <div class="flex min-w-0 flex-1 items-center gap-4">

                            <div class="flex h-20 w-24 shrink-0 items-center justify-center">
                                <template x-if="machine.image">
                                    <img :src="machine.image" :alt="machine.name"
                                        class="machine-product-image max-h-20 max-w-full object-contain"
                                        x-init="$el.complete && $el.classList.add('is-loaded')"
                                        @load="$el.classList.add('is-loaded')"
                                        x-on:error="$el.classList.add('is-loaded')">
                                </template>

                                <template x-if="!machine.image">
                                    <span class="text-xs text-gray-400">
                                        Geen afbeelding
                                    </span>
                                </template>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Machine <span x-text="index + 1"></span>
                                    <span class="text-gray-300">&middot;</span>
                                    <span class="text-red-700" x-text="machine.type"></span>
                                </p>

                                <h3 class="truncate text-lg font-bold text-gray-900" x-text="machine.name"></h3>

                                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1">
                                        <i class="fa-solid fa-puzzle-piece text-[#bf0000]" aria-hidden="true"></i>
                                        <span
                                            x-text="selectedAttachmentItems(machine).length + (selectedAttachmentItems(machine).length === 1 ? ' aanbouwdeel' : ' aanbouwdelen')"></span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1">
                                        <i class="fa-solid fa-list-check text-[#bf0000]" aria-hidden="true"></i>
                                        <span
                                            x-text="selectedOptions(machine).length + (selectedOptions(machine).length === 1 ? ' optie' : ' opties')"></span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1">
                                        <span class="h-3 w-3 rounded-full border border-gray-300"
                                            :style="{ backgroundColor: machine.cabFrameColor }" role="img"
                                            :aria-label="'Bestuurderscabine ' + machine.cabFrameColor"></span>
                                        <span class="h-3 w-3 rounded-full border border-gray-300"
                                            :style="{ backgroundColor: machine.bodyColor }" role="img"
                                            :aria-label="'Chassis / body ' + machine.bodyColor"></span>
                                        Kleuren
                                    </span>
                                    <span x-show="machine.note.trim().length > 0"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-amber-800">
                                        <i class="fa-solid fa-note-sticky" aria-hidden="true"></i>
                                        Notitie
                                    </span>
                                </div>
                            </div>

                        </div>

                        <div class="flex shrink-0 items-center gap-2">

                            <button type="button" @click="toggleMachine(machine)"
                                :aria-expanded="machine.expanded" :aria-controls="'machine-configuration-' + machine.id"
                                :data-machine-toggle="machine.id"
                                class="flex-1 whitespace-nowrap rounded-md px-5 py-3 font-bold transition sm:flex-none"
                                :class="machine.expanded
                                    ? 'border border-gray-300 bg-white text-gray-700 hover:border-gray-400'
                                    : 'bg-[#bf0000] text-white hover:bg-red-800'">
                                <span x-show="!machine.expanded">
                                    Configureren
                                    <i class="fa-solid fa-angle-down ml-2"></i>
                                </span>

                                <span x-show="machine.expanded">
                                    Inklappen
                                    <i class="fa-solid fa-angle-up ml-2"></i>
                                </span>
                            </button>

                            <button type="button" x-show="machines.length > 1"
                                @click="requestMachineRemoval(machine.id, $event)" :id="'delete-machine-' + machine.id"
                                class="rounded-md border border-gray-300 p-3 text-gray-500 hover:border-red-700 hover:text-red-700"
                                :aria-label="'Verwijder ' + machine.name">
                                <i class="fa-solid fa-trash"></i>
                            </button>

                        </div>

                    </div>

                    <div :id="'machine-configuration-' + machine.id" class="machine-accordion"
                        :class="{ 'is-open': machine.expanded }" :inert="!machine.expanded"
                        :aria-hidden="!machine.expanded">
                        <div class="machine-accordion__inner border-t border-gray-200 bg-gray-50">
                            <div class="space-y-8 p-4 sm:p-6">

                                <section>
                                <label :for="'machine-model-' + machine.id"
                                    class="mb-2 block text-lg font-bold text-gray-900">
                                    Machine
                                </label>

                                <select :id="'machine-model-' + machine.id" x-model="machine.model"
                                    @change="updateMachine(machine)"
                                    class="w-full rounded-md border border-gray-300 bg-white p-3 text-sm focus:border-[#bf0000] focus:outline-none focus:ring-1 focus:ring-[#bf0000]">
                                    <optgroup label="Hoftracs">
                                        <template x-for="option in machineOptionsForType('Hoftracs')"
                                            :key="option.value">
                                            <option :value="option.value" x-text="option.name"></option>
                                        </template>
                                    </optgroup>

                                    <optgroup label="Telescopladers">
                                        <template x-for="option in machineOptionsForType('Telescopladers')"
                                            :key="option.value">
                                            <option :value="option.value" x-text="option.name"></option>
                                        </template>
                                    </optgroup>

                                    <optgroup label="Verreikers">
                                        <template x-for="option in machineOptionsForType('Verreikers')"
                                            :key="option.value">
                                            <option :value="option.value" x-text="option.name"></option>
                                        </template>
                                    </optgroup>

                                    <optgroup label="Wielladers">
                                        <template x-for="option in machineOptionsForType('Wielladers')"
                                            :key="option.value">
                                            <option :value="option.value" x-text="option.name"></option>
                                        </template>
                                    </optgroup>
                                </select>
                                </section>

                                <section>
                                    <h3 class="mb-1 text-lg font-bold text-gray-900">
                                        Aanbouwdelen
                                    </h3>
                                    <p class="mb-3 text-sm text-gray-600">
                                        Klik op een categorie om aanbouwdelen te kiezen.
                                    </p>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                                        <template x-for="category in categories" :key="category.id">
                                            <button type="button" @click="openCategory(machine, category, $event)"
                                                :id="'category-trigger-' + machine.id + '-' + category.id"
                                                class="attachment-category-card flex w-full min-w-0 flex-col rounded-lg border-2 bg-white p-4 text-left text-gray-700 transition hover:border-[#bf0000] hover:shadow-md"
                                                :class="(machine.selected[category.id] || []).length
                                                    ? 'border-[#bf0000]'
                                                    : 'border-gray-200'">

                                                <span class="flex w-full items-start justify-between gap-2">
                                                    <span class="min-w-0 break-words font-bold text-gray-900"
                                                        x-text="category.name"></span>
                                                    <span x-show="(machine.selected[category.id] || []).length"
                                                        class="shrink-0 rounded-full bg-[#bf0000] px-2 py-0.5 text-xs font-bold text-white"
                                                        x-text="(machine.selected[category.id] || []).length"></span>
                                                </span>

                                                <span class="my-3 flex h-24 w-full items-center justify-center">
                                                    <template x-if="category.image">
                                                        <img :src="'/images/aanbouwdelen/' + category.image"
                                                            :alt="category.name"
                                                            class="machine-product-image max-h-24 max-w-full object-contain"
                                                            x-init="$el.complete && $el.classList.add('is-loaded')"
                                                            @load="$el.classList.add('is-loaded')"
                                                            x-on:error="$el.classList.add('is-loaded')">
                                                    </template>

                                                    <template x-if="!category.image">
                                                        <span class="text-sm text-gray-400">
                                                            Geen afbeelding
                                                        </span>
                                                    </template>
                                                </span>

                                                <span class="mt-auto flex w-full min-w-0 flex-wrap gap-1">
                                                    <template x-for="option in (machine.selected[category.id] || [])"
                                                        :key="option">
                                                        <span
                                                            class="max-w-full break-words rounded bg-red-50 px-2 py-1 text-xs text-red-700"
                                                            x-text="option"></span>
                                                    </template>

                                                    <span x-show="!(machine.selected[category.id] || []).length"
                                                        class="text-xs text-gray-400">
                                                        Nog niets geselecteerd
                                                    </span>
                                                </span>
                                            </button>
                                        </template>
                                    </div>
                                </section>

                                <section>
                                    <h3 class="mb-1 text-lg font-bold text-gray-900">
                                        Kleuren
                                    </h3>
                                    <p class="mb-3 text-sm text-gray-600">
                                        Kies apart de kleuren voor de bestuurderscabine en de buitenkant van uw machine.
                                    </p>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <label
                                            class="flex items-center gap-3 rounded-lg border border-gray-200 bg-white p-3 text-sm font-semibold text-gray-700">
                                            <input type="color" x-model="machine.cabFrameColor"
                                                class="h-10 w-14 shrink-0 cursor-pointer rounded-md border border-gray-300 bg-white p-1">
                                            <span class="min-w-0">
                                                Bestuurderscabine
                                                <span class="block font-mono text-xs font-normal uppercase text-gray-500"
                                                    x-text="machine.cabFrameColor"></span>
                                            </span>
                                        </label>

                                        <label
                                            class="flex items-center gap-3 rounded-lg border border-gray-200 bg-white p-3 text-sm font-semibold text-gray-700">
                                            <input type="color" x-model="machine.bodyColor"
                                                class="h-10 w-14 shrink-0 cursor-pointer rounded-md border border-gray-300 bg-white p-1">
                                            <span class="min-w-0">
                                                Chassis / body
                                                <span class="block font-mono text-xs font-normal uppercase text-gray-500"
                                                    x-text="machine.bodyColor"></span>
                                            </span>
                                        </label>
                                    </div>
                                </section>

        <section>
            <div class="mb-3 flex flex-wrap items-end justify-between gap-2">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">
                        Overige opties
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Kies per categorie de gewenste uitvoering.
                    </p>
                </div>

                <span class="rounded-full px-3 py-1 text-xs font-semibold"
                    :class="chosenExtraCategoryCount(machine)
                        ? 'bg-red-50 text-[#bf0000]'
                        : 'bg-gray-100 text-gray-500'"
                    x-text="chosenExtraCategoryCount(machine) + ' van ' + extraOptionCategories.length + ' categorieën'"></span>
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-gray-200">
                <div class="grid grid-cols-1 gap-px sm:grid-cols-2 xl:grid-cols-3">
                    <template x-for="(category, index) in extraOptionCategories" :key="category.name">
                        <div x-data="{ open: false }" @keydown.escape.stop="open = false"
                            @click.outside="open = false"
                            class="bg-white p-4 transition-colors sm:last:even:col-span-2 xl:last:even:col-span-1"
                            :class="{ 'bg-red-50/40': machine.extraOptions[index].length }">
                            <p :id="'machine-extra-option-label-' + machine.id + '-' + index"
                                class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full"
                                    :class="machine.extraOptions[index].length ? 'bg-[#bf0000]' : 'bg-gray-300'"></span>
                                <span class="min-w-0 break-words" x-text="category.name"></span>
                            </p>

                            <button type="button" @click="open = !open" :aria-expanded="open"
                                :aria-controls="'machine-extra-option-' + machine.id + '-' + index"
                                :aria-labelledby="'machine-extra-option-label-' + machine.id + '-' + index"
                                class="flex w-full items-center justify-between gap-2 rounded-md border bg-white py-2.5 pl-3 pr-3 text-left text-sm transition-colors hover:border-gray-400 focus:border-[#bf0000] focus:outline-none focus:ring-1 focus:ring-[#bf0000]"
                                :class="machine.extraOptions[index].length
                                    ? 'border-[#bf0000] font-medium text-gray-900'
                                    : 'border-gray-300 text-gray-500'">
                                <span class="truncate" x-text="extraOptionSummary(machine, index)"></span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400 transition-transform"
                                    :class="{ 'rotate-180': open }" aria-hidden="true"></i>
                            </button>

                            <div :id="'machine-extra-option-' + machine.id + '-' + index" x-show="open" x-cloak
                                x-transition.origin.top
                                class="mt-2 max-h-64 overflow-y-auto rounded-md border border-gray-200 bg-white py-1 shadow-sm">
                                <template x-for="option in category.options" :key="option">
                                    <label
                                        class="flex cursor-pointer items-center gap-3 px-3 py-2 text-sm text-gray-800 hover:bg-gray-50"
                                        :class="{ 'bg-red-50': machine.extraOptions[index].includes(option) }">
                                        <input type="checkbox" :value="option" x-model="machine.extraOptions[index]"
                                            class="h-4 w-4 accent-red-700">
                                        <span x-text="option"></span>
                                    </label>
                                </template>

                                <p x-show="!category.options.length" class="px-3 py-2 text-sm text-gray-400">
                                    Nog geen opties beschikbaar.
                                </p>

                                <div x-show="machine.extraOptions[index].length"
                                    class="mt-1 border-t border-gray-100 px-3 pb-1 pt-2">
                                    <button type="button" @click="machine.extraOptions[index] = []"
                                        class="text-xs font-semibold text-gray-500 hover:text-[#bf0000]">
                                        Selectie wissen
                                    </button>
                                </div>
                            </div>

                            <div x-show="!open && machine.extraOptions[index].length > 1" class="mt-2 flex flex-wrap gap-1">
                                <template x-for="option in machine.extraOptions[index]" :key="option">
                                    <span class="max-w-full break-words rounded bg-red-50 px-2 py-0.5 text-xs text-red-700"
                                        x-text="option"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

                                <section>
                                    <label :for="'machine-note-' + machine.id"
                                        class="mb-1 block text-lg font-bold text-gray-900">
                                        Notitie
                                    </label>
                                    <p class="mb-3 text-sm text-gray-600">
                                        Voeg een notitie toe voor deze machine.
                                    </p>
                                    <textarea :id="'machine-note-' + machine.id" x-model="machine.note" rows="3"
                                        placeholder="Ik zou dit graag zo willen..."
                                        class="w-full resize-none rounded-md border border-gray-300 bg-white p-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#bf0000] focus:outline-none focus:ring-1 focus:ring-[#bf0000]"></textarea>
                                </section>

                                <div class="flex justify-end border-t border-gray-200 pt-6">
                                    <button type="button" @click="saveConfiguration(machine)"
                                        class="rounded-md bg-[#bf0000] px-6 py-3 font-bold text-white transition hover:bg-red-800">
                                        Configuratie opslaan
                                        <i class="fa-solid fa-check ml-2"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </template>

    <div x-show="deleteConfirmationOpen" x-cloak x-transition.opacity @click.self="closeMachineDeleteConfirmation()"
        @keydown.escape.window="closeMachineDeleteConfirmation()"
        class="fixed inset-0 z-[110] flex items-center justify-center bg-black/50 p-4">
        <div id="delete-machine-dialog" role="dialog" aria-modal="true" aria-labelledby="delete-machine-title"
            @keydown.tab="trapDialogFocus($event, 'delete-machine-dialog')" x-show="deleteConfirmationOpen" x-transition
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
            <div class="mb-4 flex items-start gap-3">
                <span
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-[#bf0000]">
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
                <button type="button" @click="closeMachineDeleteConfirmation()" id="cancel-machine-removal"
                    class="rounded-md border border-gray-300 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-50">
                    Annuleren
                </button>
                <button type="button" @click="confirmMachineRemoval()"
                    class="rounded-md bg-[#bf0000] px-4 py-2 font-semibold text-white hover:bg-red-800">
                    Verwijderen
                </button>
            </div>
        </div>
    </div>

    <button type="button" @click="addMachine()" id="add-machine"
        class="w-full border-2 border-dashed border-gray-400 hover:border-[#bf0000] hover:text-[#bf0000] rounded-lg p-5 text-gray-600 font-bold transition">
        <i class="fa-solid fa-plus mr-2"></i>
        Machine toevoegen
    </button>

    <div x-show="activeCategory !== null" x-cloak x-transition.opacity @click.self="closeCategory()"
        @keydown.escape.window="closeCategory()"
        class="fixed inset-0 z-[100] bg-black/50 flex items-center justify-center p-4">

        <div id="category-options-dialog" x-show="activeCategory !== null" x-transition role="dialog" aria-modal="true"
            aria-labelledby="category-dialog-title" @keydown.tab="trapDialogFocus($event, 'category-options-dialog')"
            class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[85vh] overflow-y-auto">

            <div class="flex justify-between items-center p-5 border-b">

                <h2 id="category-dialog-title" class="text-xl font-bold" x-text="activeCategory?.name + ' kiezen'"></h2>

                <button type="button" @click="closeCategory()" id="category-dialog-close"
                    aria-label="Categorievenster sluiten"
                    class="flex h-11 w-11 items-center justify-center rounded-full text-2xl text-gray-500 hover:bg-gray-100 hover:text-black">
                    &times;
                </button>

            </div>

            <div class="p-6">

                <p class="text-gray-500 mb-5">
                    Selecteer de gewenste aanbouwdelen.
                </p>

                <template x-if="activeCategory?.options.length">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <template x-for="option in activeCategory.options" :key="option">

                            <label
                                class="flex items-center gap-3 border rounded-md p-4 cursor-pointer hover:border-[#bf0000]"
                                :class="editing.includes(option)
                                    ? 'border-[#bf0000] bg-red-50'
                                    : 'border-gray-300'">

                                <input type="checkbox" :value="option" x-model="editing" class="w-5 h-5 accent-red-700">

                                <span x-text="option" class="font-medium"></span>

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

                <button type="button" @click="editing = []" class="text-gray-500 hover:text-red-700">
                    Selectie wissen
                </button>

                <div class="flex gap-2">

                    <button type="button" @click="closeCategory()" class="border rounded-md px-5 py-2">
                        Annuleren
                    </button>

                    <button type="button" @click="saveCategory()"
                        class="bg-[#bf0000] hover:bg-red-800 text-white rounded-md px-6 py-2 font-bold">
                        Opslaan
                    </button>

                </div>

            </div>

        </div>

    </div>

        </div>

        <aside aria-labelledby="shopping-list-title"
            class="rounded-lg border border-gray-300 bg-white shadow-sm lg:sticky lg:top-28">
            <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
                <h2 id="shopping-list-title" class="flex items-center gap-2 text-lg helvetica-black text-gray-900">
                    <i class="fa-solid fa-clipboard-list text-[#bf0000]"></i>
                    Overzicht
                </h2>
                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600"
                    x-text="machines.length + (machines.length === 1 ? ' machine' : ' machines')"></span>
            </div>

            <ol class="max-h-[calc(100vh-17rem)] divide-y divide-gray-200 overflow-y-auto">
                <template x-for="(machine, index) in machines" :key="machine.id">
                    <li class="px-5 py-4">
                        <div class="flex items-start gap-3">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#bf0000] text-xs font-bold text-white"
                                x-text="index + 1"></span>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500"
                                    x-text="machine.type"></p>
                                <div class="flex items-baseline justify-between gap-2">
                                    <button type="button" @click="focusMachine(machine)"
                                        class="truncate text-left font-bold text-gray-900 hover:text-[#bf0000]"
                                        x-text="machine.name"></button>
                                    <span class="shrink-0 text-xs text-gray-400">Prijs volgt</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 space-y-3 border-l-2 border-gray-100 pl-4 ml-3">
                            <div x-show="selectedAttachments(machine).length">
                                <p class="mb-1 text-xs font-semibold text-gray-500">Aanbouwdelen</p>
                                <ul class="space-y-1">
                                    <template x-for="item in selectedAttachmentItems(machine)" :key="item.key">
                                        <li class="flex items-baseline justify-between gap-2 text-sm">
                                            <span class="min-w-0 text-gray-800">
                                                <span x-text="item.option"></span>
                                                <span class="text-xs text-gray-400"
                                                    x-text="'(' + item.category + ')'"></span>
                                            </span>
                                            <span class="shrink-0 text-xs text-gray-400">&ndash;</span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <div x-show="selectedOptions(machine).length">
                                <p class="mb-1 text-xs font-semibold text-gray-500">Opties</p>
                                <ul class="space-y-1">
                                    <template x-for="item in selectedOptions(machine)" :key="item.key">
                                        <li class="flex items-baseline justify-between gap-2 text-sm">
                                            <span class="min-w-0 text-gray-800">
                                                <span x-text="item.option"></span>
                                                <span class="text-xs text-gray-400"
                                                    x-text="'(' + item.category + ')'"></span>
                                            </span>
                                            <span class="shrink-0 text-xs text-gray-400">&ndash;</span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <div>
                                <p class="mb-1 text-xs font-semibold text-gray-500">Kleuren</p>
                                <div class="flex items-center gap-3 text-xs text-gray-600">
                                    <span class="flex items-center gap-1.5">
                                        <span class="h-3.5 w-3.5 rounded-full border border-gray-300"
                                            :style="{ backgroundColor: machine.cabFrameColor }"></span>
                                        Cabine
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <span class="h-3.5 w-3.5 rounded-full border border-gray-300"
                                            :style="{ backgroundColor: machine.bodyColor }"></span>
                                        Chassis
                                    </span>
                                </div>
                            </div>

                            <p x-show="!selectedAttachments(machine).length && !selectedOptions(machine).length"
                                class="text-xs text-gray-400">
                                Nog geen aanbouwdelen of opties gekozen.
                            </p>
                        </div>

                    </li>
                </template>
            </ol>

            <div class="border-t border-gray-200 bg-gray-50 px-5 py-4">
                <div class="flex items-baseline justify-between">
                    <span class="font-bold text-gray-900">Totaal</span>
                    <span class="text-sm text-gray-500">Prijs volgt</span>
                </div>

                <div class="offerte-aanvragen mt-4 flex flex-col gap-2">
                    <button type="button"
                        class="w-full rounded-md bg-[#bf0000] px-4 py-3 font-bold text-white transition hover:bg-red-800">
                        Offerte aanvragen
                        <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i>
                    </button>
                    <button type="button"
                        class="w-full rounded-md border border-[#bf0000] bg-white px-4 py-2.5 text-sm font-semibold text-[#bf0000] transition hover:bg-red-50">
                        <i class="fa-regular fa-floppy-disk mr-2" aria-hidden="true"></i>
                        Opslaan op mijn account
                    </button>
                </div>
            </div>
        </aside>

    </div>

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

                    <div
                        class="bg-red-100 text-[#bf0000] rounded-full w-14 h-14 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-phone text-xl"></i>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">
                            Bel of mail ons
                        </h3>

                        <a href="tel:0321322427" class="text-[#bf0000] font-bold text-xl hover:text-red-800 transition">
                            0321-322427
                        </a>

                        <p class="text-sm text-gray-500 mt-2">
                            Maandag t/m vrijdag van 08:00 - 17:00 uur
                        </p>
                    </div>

                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6 flex items-center gap-5 shadow-sm">

                    <div
                        class="bg-red-100 text-[#bf0000] rounded-full w-14 h-14 flex items-center justify-center shrink-0">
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
        <div
            class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-8 sm:grid-cols-2 lg:grid-cols-[1.55fr_repeat(4,minmax(0,1fr))]">
            <div class="sm:col-span-2 lg:col-span-1">
                <img class="block w-70" src="{{ asset('images/weidemann-logo.png') }}" alt="Weidemann Logo">
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Machines</h3>
                <a href="https://weidemann.nl/machines/hoftracs"
                    class="text-sm text-gray-700 hover:text-red-700">Hoftracs</a>
                <a href="https://weidemann.nl/machines/telescooplader"
                    class="text-sm text-gray-700 hover:text-red-700">Telescoopladers</a>
                <a href="https://weidemann.nl/machines/wielladers"
                    class="text-sm text-gray-700 hover:text-red-700">Wielladers</a>
                <a href="https://weidemann.nl/machines/verreikers"
                    class="text-sm text-gray-700 hover:text-red-700">Verreikers</a>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Oplossingen</h3>
                <a href="https://weidemann.nl/oplossingen/melkveehouderij"
                    class="text-sm text-gray-700 hover:text-red-700">Melkveehouderij</a>
                <a href="https://weidemann.nl/oplossingen/vleesveehouderij"
                    class="text-sm text-gray-700 hover:text-red-700">Vleesveehouderij</a>
                <a href="https://weidemann.nl/oplossingen/tuinbouw"
                    class="text-sm text-gray-700 hover:text-red-700">Tuinbouw / Kassen</a>
                <a href="https://weidemann.nl/oplossingen/industrie"
                    class="text-sm text-gray-700 hover:text-red-700">Grondverzet en erf</a>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Over Weidemann</h3>
                <a href="https://weidemann.nl/over-ons" class="text-sm text-gray-700 hover:text-red-700">Over Ons</a>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="helvetica-black text-sm uppercase text-red-700">Service &amp; Support</h3>
                <a href="https://weidemann.nl/service-en-support"
                    class="text-sm text-gray-700 hover:text-red-700">Service en support</a>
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

                    <a href="tel:0321322427" class="text-white font-bold text-lg hover:text-red-500 transition">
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

            <div
                class="border-t border-gray-700 mt-8 pt-5 flex flex-col md:flex-row justify-between items-center gap-4">

                <p class="text-sm text-gray-400">
                    © 2026 Weidemann Nederland
                </p>

                <div class="flex flex-wrap justify-center gap-5 text-sm">

                    <a href="https://weidemann.nl/privacyverklaring" class="hover:text-white transition">
                        Privacyverklaring
                    </a>

                    <a href="https://weidemann.nl/disclaimer" class="hover:text-white transition">
                        Disclaimer
                    </a>

                    <a href="https://weidemann.nl/cookieverklaring" class="hover:text-white transition">
                        Cookieverklaring
                    </a>

                </div>

            </div>

        </div>

    </div>


</body>

</html>