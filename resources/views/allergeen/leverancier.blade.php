<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overzicht leverancier gegevens') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Titel volgens Wireframe-03 & Wireframe-04 -->
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 border-b-2 border-gray-200 pb-1">
                        Overzicht leverancier gegevens
                    </h1>
                    <a href="{{ route('allergeen.overzicht') }}" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-900 underline font-medium">
                        &larr; Terug naar overzicht allergenen
                    </a>
                </div>

                <div class="mb-4 text-sm text-gray-600">
                    Product: <span class="font-semibold text-gray-900">{{ $leverancier->ProductNaam ?? 'Onbekend' }}</span>
                </div>

                <!-- Waarschuwing bij ontbreken van adresgegevens (Scenario 03) -->
                @if(!$heeftAdres)
                    <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 font-semibold text-sm">
                        Er is zijn geen adresgegevens bekent
                    </div>
                @endif

                <!-- Tabel volgens Wireframe-03 & Wireframe-04 -->
                <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm mb-6">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Naam Leverancier
                                </th>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Contactpersoon
                                </th>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Mobiel
                                </th>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Stad
                                </th>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Straat
                                </th>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Huisnummer
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                    {{ $leverancier->LeverancierNaam ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    {{ $leverancier->ContactPersoon ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    {{ $leverancier->Mobiel ?? '-' }}
                                </td>

                                @if($heeftAdres)
                                    <!-- Scenario 02: Adresgegevens aanwezig (Wireframe-03) -->
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                        {{ $leverancier->Stad ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                        {{ $leverancier->Straat ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                        {{ $leverancier->Huisnummer ?? '-' }}
                                    </td>
                                @else
                                    <!-- Scenario 03: Geen adresgegevens aanwezig (Wireframe-04) -->
                                    <td colspan="3" class="px-6 py-4 text-center text-red-600 font-semibold bg-red-50">
                                        Er is zijn geen adresgegevens bekent
                                    </td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center">
                    <a href="{{ route('allergeen.overzicht') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                        &larr; Terug naar overzicht allergenen
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
