<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overzicht Allergenen') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Titel volgens Wireframe-02 -->
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 border-b-2 border-gray-200 pb-1">
                        Overzicht Allergenen
                    </h1>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 underline">
                        &larr; Terug naar Homepagina
                    </a>
                </div>

                <!-- Meldingen -->
                @if(session('error_melding'))
                    <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 text-sm">
                        {{ session('error_melding') }}
                    </div>
                @endif

                <!-- Keuzelijst formulier volgens Wireframe-02 -->
                <form action="{{ route('allergeen.overzicht') }}" method="GET" class="mb-6 flex flex-wrap items-center gap-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label for="allergeen_id" class="text-base font-semibold text-gray-800">
                        Allergeen:
                    </label>

                    <div class="relative">
                        <select id="allergeen_id" name="allergeen_id" class="block w-64 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Toon alle allergenen --</option>
                            @foreach($allergenen as $allergeen)
                                <option value="{{ $allergeen->Id }}" {{ (string)$geselecteerdAllergeenId === (string)$allergeen->Id ? 'selected' : '' }}>
                                    {{ $allergeen->Naam }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition">
                        Maak Selectie
                    </button>

                    @if(!empty($geselecteerdAllergeenId))
                        <a href="{{ route('allergeen.overzicht') }}" class="text-sm text-gray-500 hover:text-gray-700 underline">
                            Filters wissen
                        </a>
                    @endif
                </form>

                <!-- Tabel volgens Wireframe-02 -->
                <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Naam Product
                                </th>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Naam Allergeen
                                </th>
                                <th scope="col" class="px-6 py-3 text-left font-bold text-gray-700 uppercase tracking-wider">
                                    Omschrijving
                                </th>
                                <th scope="col" class="px-6 py-3 text-center font-bold text-gray-700 uppercase tracking-wider">
                                    Aantal Aanwezig
                                </th>
                                <th scope="col" class="px-6 py-3 text-center font-bold text-gray-700 uppercase tracking-wider">
                                    info
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($producten as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                        {{ $item->ProductNaam ?? $item->Naam ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        {{ $item->AllergeenNaam ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $item->Omschrijving ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-gray-800 font-semibold">
                                        {{ $item->AantalAanwezig !== null ? $item->AantalAanwezig : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <a href="{{ route('allergeen.leverancier', ['productId' => $item->ProductId ?? $item->Id]) }}" 
                                           title="Bekijk leverancier informatie" 
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-base hover:bg-blue-200 transition shadow-sm">
                                            ?
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Er zijn geen producten gevonden die aan deze selectie voldoen.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Server-side Pagination (Max 4 per pagina) -->
                @if($producten instanceof \Illuminate\Contracts\Pagination\Paginator && $producten->hasPages())
                    <div class="mt-6">
                        {{ $producten->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
