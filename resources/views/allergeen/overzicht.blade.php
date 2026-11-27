<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Titel exact in dezelfde stijl als Overzicht Leveranciers -->
                <h1 class="text-2xl font-normal mb-6">
                    <u>Overzicht Allergenen</u>
                </h1>

                <!-- Foutmelding indien van toepassing -->
                @if(session('error_melding'))
                    <div class="mb-4 p-3 border border-red-500 bg-red-100 text-red-800 text-sm">
                        {{ session('error_melding') }}
                    </div>
                @endif

                <!-- Keuzelijst formulier volgens Wireframe-02 -->
                <form action="{{ route('allergeen.overzicht') }}" method="GET" class="mb-6 flex flex-row items-center space-x-4">
                    <label for="allergeen_id" class="text-base font-normal">
                        Allergeen:
                    </label>

                    <select id="allergeen_id" name="allergeen_id" class="border border-black bg-white px-3 py-1 text-base focus:outline-none w-64">
                        <option value="">Maak een keuze</option>
                        @foreach($allergenen as $allergeen)
                            <option value="{{ $allergeen->Id }}" {{ (string)$geselecteerdAllergeenId === (string)$allergeen->Id ? 'selected' : '' }}>
                                {{ $allergeen->Naam }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-1 border border-black bg-white hover:bg-gray-100 text-black font-normal text-sm">
                        Maak Selectie
                    </button>

                    @if(!empty($geselecteerdAllergeenId))
                        <a href="{{ route('allergeen.overzicht') }}" class="text-sm underline text-gray-600 hover:text-black">
                            Alles tonen
                        </a>
                    @endif
                </form>

                <!-- Tabel in dezelfde stijl: zwarte randen, border-collapse -->
                <table class="w-full border-collapse border border-black text-left text-base mb-6">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Naam Product</th>
                            <th class="border border-black p-2 font-normal">Naam Allergeen</th>
                            <th class="border border-black p-2 font-normal">Omschrijving</th>
                            <th class="border border-black p-2 text-center font-normal">Aantal Aanwezig</th>
                            <th class="border border-black p-2 text-center font-normal">info</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($producten as $item)
                            <tr>
                                <td class="border border-black p-2">{{ $item->ProductNaam ?? $item->Naam ?? '' }}</td>
                                <td class="border border-black p-2">{{ $item->AllergeenNaam ?? '' }}</td>
                                <td class="border border-black p-2">{{ $item->Omschrijving ?? '' }}</td>
                                <td class="border border-black p-2 text-center">{{ $item->AantalAanwezig !== null ? $item->AantalAanwezig : '' }}</td>
                                <td class="border border-black p-2 text-center">
                                    {{-- Vraagteken-icoon / link volgens Wireframe-02 --}}
                                    <a href="{{ route('allergeen.leverancier', ['productId' => $item->ProductId ?? $item->Id]) }}" 
                                       title="Informatie leverancier"
                                       class="inline-block text-xl font-bold hover:underline px-2">
                                        ?
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border border-black p-4 text-center">
                                    Geen producten gevonden die aan deze selectie voldoen.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Onderbalk met paginering links en home knop rechts direct onder de tabel exact volgens het voorbeeld -->
                <div class="mt-4 flex flex-row justify-between items-center">
                    {{-- Nette paginering in wireframe-stijl (< 1 2 >) --}}
                    <div>
                        @if ($producten instanceof \Illuminate\Contracts\Pagination\Paginator && $producten->hasPages())
                            <div class="flex items-center space-x-1 text-sm">
                                {{-- Vorige pagina knop --}}
                                @if ($producten->onFirstPage())
                                    <span class="px-3 py-1 border border-gray-300 text-gray-400 bg-gray-50 cursor-not-allowed">&lt;</span>
                                @else
                                    <a href="{{ $producten->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1 border border-black bg-white hover:bg-gray-100 text-black">&lt;</a>
                                @endif

                                {{-- Paginanummers --}}
                                @foreach ($producten->getUrlRange(1, $producten->lastPage()) as $page => $url)
                                    @if ($page == $producten->currentPage())
                                        <span class="px-3 py-1 border border-black bg-gray-200 text-black font-semibold">{{ $page }}</span>
                                    @else
                                        <a href="{{ $producten->appends(request()->query())->url($page) }}" class="px-3 py-1 border border-black bg-white hover:bg-gray-100 text-black">{{ $page }}</a>
                                    @endif
                                @endforeach

                                {{-- Volgende pagina knop --}}
                                @if ($producten->hasMorePages())
                                    <a href="{{ $producten->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1 border border-black bg-white hover:bg-gray-100 text-black">&gt;</a>
                                @else
                                    <span class="px-3 py-1 border border-gray-300 text-gray-400 bg-gray-50 cursor-not-allowed">&gt;</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Home knop rechtsonder exact volgens het voorbeeld --}}
                    <div>
                        <a href="{{ route('dashboard') }}" class="px-6 py-2 border border-black bg-white hover:bg-gray-100 text-black font-normal text-sm inline-block">
                            home
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
