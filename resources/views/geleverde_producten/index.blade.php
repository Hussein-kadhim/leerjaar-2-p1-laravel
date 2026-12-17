<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Titel + Datumfilter op één rustige rij volgens Wireframe-02 -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <h1 class="text-2xl font-normal">
                        <u>Overzicht geleverde producten</u>
                    </h1>

                    <form action="{{ route('geleverde-producten.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                        <div class="flex items-center gap-2">
                            <label for="start_datum" class="text-sm font-normal">Startdatum:</label>
                            <input
                                type="date"
                                id="start_datum"
                                name="start_datum"
                                value="{{ $startDatum ?? '' }}"
                                class="border border-black bg-white px-2 py-1 text-sm focus:outline-none"
                            >
                        </div>

                        <div class="flex items-center gap-2">
                            <label for="eind_datum" class="text-sm font-normal">Einddatum:</label>
                            <input
                                type="date"
                                id="eind_datum"
                                name="eind_datum"
                                value="{{ $eindDatum ?? '' }}"
                                class="border border-black bg-white px-2 py-1 text-sm focus:outline-none"
                            >
                        </div>

                        <button type="submit" class="px-4 py-1 border border-black bg-white hover:bg-gray-100 text-black font-normal text-sm">
                            Maak Selectie
                        </button>

                        @if(!empty($startDatum) || !empty($eindDatum))
                            <a href="{{ route('geleverde-producten.index') }}" class="text-sm underline text-gray-600 hover:text-black">
                                Alles tonen
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Server-side validatiefouten -->
                @if(!empty($validatieFouten))
                    <div class="mb-4 p-3 border border-red-500 bg-red-100 text-red-800 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($validatieFouten as $fout)
                                <li>{{ $fout }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Foutmelding vanuit sessie -->
                @if(session('error_melding'))
                    <div class="mb-4 p-3 border border-red-500 bg-red-100 text-red-800 text-sm">
                        {{ session('error_melding') }}
                    </div>
                @endif

                <!-- Vaste hoogte & vaste kolombreedtes voor een rustig beeld bij paginawissel -->
                <div class="min-h-[250px]">
                    <table class="w-full table-fixed border-collapse border border-black text-left text-base mb-6">
                        <thead>
                            <tr>
                                <th class="w-[22%] border border-black p-2 font-normal">Naam Leverancier</th>
                                <th class="w-[22%] border border-black p-2 font-normal">Contactpersoon</th>
                                <th class="w-[26%] border border-black p-2 font-normal">Productnaam</th>
                                <th class="w-[18%] border border-black p-2 text-center font-normal">Totaal geleverd</th>
                                <th class="w-[12%] border border-black p-2 text-center font-normal">Specificatie</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producten as $item)
                                <tr class="h-12">
                                    <td class="border border-black p-2 truncate">{{ $item->LeverancierNaam ?? '' }}</td>
                                    <td class="border border-black p-2 truncate">{{ $item->ContactPersoon ?? '' }}</td>
                                    <td class="border border-black p-2 truncate">{{ $item->ProductNaam ?? '' }}</td>
                                    <td class="border border-black p-2 text-center">{{ $item->TotaalGeleverd ?? 0 }}</td>
                                    <td class="border border-black p-2 text-center">
                                        <a href="{{ route('geleverde-producten.specificatie', array_merge(['productId' => $item->ProductId], array_filter(['start_datum' => $startDatum, 'eind_datum' => $eindDatum]))) }}"
                                           title="Specificatie geleverde producten"
                                           class="inline-block text-xl font-bold hover:underline px-2">
                                            ?
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="h-16">
                                    <td colspan="5" class="border border-black p-4 text-center">
                                        Er zijn geen leveringen geweest van producten in deze periode
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Onderbalk met rustige paginering links en home-knop rechts -->
                <div class="mt-4 flex flex-row justify-between items-center">
                    <div class="min-h-[34px] flex items-center">
                        @if ($producten instanceof \Illuminate\Contracts\Pagination\Paginator && $producten->hasPages())
                            <div class="flex items-center space-x-1 text-sm">
                                @if ($producten->onFirstPage())
                                    <span class="px-3 py-1 border border-gray-300 text-gray-400 bg-gray-50 cursor-not-allowed">&lt;</span>
                                @else
                                    <a href="{{ $producten->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1 border border-black bg-white hover:bg-gray-100 text-black">&lt;</a>
                                @endif

                                @foreach ($producten->getUrlRange(1, $producten->lastPage()) as $page => $url)
                                    @if ($page == $producten->currentPage())
                                        <span class="px-3 py-1 border border-black bg-gray-200 text-black font-semibold">{{ $page }}</span>
                                    @else
                                        <a href="{{ $producten->appends(request()->query())->url($page) }}" class="px-3 py-1 border border-black bg-white hover:bg-gray-100 text-black">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if ($producten->hasMorePages())
                                    <a href="{{ $producten->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1 border border-black bg-white hover:bg-gray-100 text-black">&gt;</a>
                                @else
                                    <span class="px-3 py-1 border border-gray-300 text-gray-400 bg-gray-50 cursor-not-allowed">&gt;</span>
                                @endif
                            </div>
                        @endif
                    </div>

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
