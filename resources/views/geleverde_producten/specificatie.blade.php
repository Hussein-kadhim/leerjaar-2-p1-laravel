<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Titel volgens Wireframe-03 -->
                <h1 class="text-2xl font-normal mb-6">
                    <u>Specificatie geleverde producten</u>
                </h1>

                <!-- Tijdvak en productinformatie exact volgens Wireframe-03 -->
                <div class="mb-6 space-y-1 text-base">
                    @if(!empty($startDatum) && !empty($eindDatum))
                        <p><span class="font-semibold">Startdatum:</span> {{ \Carbon\Carbon::parse($startDatum)->format('d-m-Y') }}</p>
                        <p><span class="font-semibold">Einddatum:</span> {{ \Carbon\Carbon::parse($eindDatum)->format('d-m-Y') }}</p>
                    @endif
                    <p><span class="font-semibold">Productnaam:</span> {{ $productInfo->ProductNaam ?? '' }}</p>
                    <p>
                        <span class="font-semibold">Allergenen:</span>
                        @if(isset($allergenen) && count($allergenen) > 0)
                            {{ collect($allergenen)->pluck('Naam')->implode(', ') }}
                        @else
                            Geen allergenen
                        @endif
                    </p>
                </div>

                <!-- Tabel met leveringsdata (nieuwste eerst) en aantallen volgens Wireframe-03 -->
                <table class="w-full max-w-md border-collapse border border-black text-left text-base mb-6">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Datum levering</th>
                            <th class="border border-black p-2 text-center font-normal">Aantal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leveringen as $levering)
                            <tr>
                                <td class="border border-black p-2">{{ \Carbon\Carbon::parse($levering->DatumLevering)->format('d-m-Y') }}</td>
                                <td class="border border-black p-2 text-center">{{ $levering->Aantal }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50 font-semibold">
                            <td class="border border-black p-2">Totaal geleverd</td>
                            <td class="border border-black p-2 text-center">{{ $totaalGeleverd }}</td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Onderbalk met Terug (met behoud van filter) en home -->
                <div class="mt-4 flex flex-row justify-between items-center">
                    <div>
                        <a href="{{ route('geleverde-producten.index', array_filter(['start_datum' => $startDatum, 'eind_datum' => $eindDatum])) }}"
                           class="px-6 py-2 border border-black bg-white hover:bg-gray-100 text-black font-normal text-sm inline-block">
                            Terug
                        </a>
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
