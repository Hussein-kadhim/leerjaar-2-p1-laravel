<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Titel exact in dezelfde stijl (Wireframe-03 & 04) -->
                <h1 class="text-2xl font-normal mb-6">
                    <u>Overzicht leverancier gegevens</u>
                </h1>

                <!-- Tabel met zwarte randen volgens Wireframe-03 & 04 -->
                <table class="w-full border-collapse border border-black text-left text-base mb-6">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Naam Leverancier</th>
                            <th class="border border-black p-2 font-normal">Contactpersoon</th>
                            <th class="border border-black p-2 font-normal">Mobiel</th>
                            <th class="border border-black p-2 font-normal">Stad</th>
                            <th class="border border-black p-2 font-normal">Straat</th>
                            <th class="border border-black p-2 font-normal">Huisnummer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-black p-2">{{ $leverancier->LeverancierNaam ?? '' }}</td>
                            <td class="border border-black p-2">{{ $leverancier->ContactPersoon ?? '' }}</td>
                            <td class="border border-black p-2">{{ $leverancier->Mobiel ?? '' }}</td>

                            @if($heeftAdres)
                                {{-- Scenario 02: Adresgegevens aanwezig (Wireframe-03) --}}
                                <td class="border border-black p-2">{{ $leverancier->Stad ?? '' }}</td>
                                <td class="border border-black p-2">{{ $leverancier->Straat ?? '' }}</td>
                                <td class="border border-black p-2">{{ $leverancier->Huisnummer ?? '' }}</td>
                            @else
                                {{-- Scenario 03: Geen adresgegevens (Wireframe-04) --}}
                                <td colspan="3" class="border border-black p-2">
                                    Er is zijn geen adresgegevens bekent
                                </td>
                            @endif
                        </tr>
                    </tbody>
                </table>

                <!-- Onderbalk met knop naar overzicht allergenen en home knop -->
                <div class="mt-4 flex flex-row justify-between items-center">
                    <div>
                        <a href="{{ route('allergeen.overzicht') }}" class="px-6 py-2 border border-black bg-white hover:bg-gray-100 text-black font-normal text-sm inline-block">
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
