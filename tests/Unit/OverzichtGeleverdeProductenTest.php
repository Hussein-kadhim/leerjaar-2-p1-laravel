<?php

namespace Tests\Unit;

use App\Http\Controllers\GeleverdProductController;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class OverzichtGeleverdeProductenTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test 1 (Scenario 01): Controleer of index() de juiste view retourneert
     * met gepagineerde geleverde producten voor een geldig tijdsvak (08-04-2023 t/m 19-04-2023).
     */
    public function test_index_returns_correct_view_with_paginated_products_for_valid_date_range(): void
    {
        $fakeDeliveries = collect([
            (object) [
                'LeverancierId' => 1,
                'LeverancierNaam' => 'Venco',
                'ContactPersoon' => 'Bert van Linge',
                'ProductId' => 1,
                'ProductNaam' => 'Mintnopjes',
                'TotaalGeleverd' => 44,
            ],
            (object) [
                'LeverancierId' => 2,
                'LeverancierNaam' => 'Astra Sweets',
                'ContactPersoon' => 'Jasper del Monte',
                'ProductId' => 5,
                'ProductNaam' => 'Cola Flesjes',
                'TotaalGeleverd' => 45,
            ],
        ]);

        $paginator = new LengthAwarePaginator($fakeDeliveries, 2, 4, 1);

        /** @var ProductPerLeverancier&MockInterface $modelMock */
        $modelMock = Mockery::mock(ProductPerLeverancier::class);
        $modelMock->shouldReceive('getGeleverdeProductenPaginated')
            ->once()
            ->with('2023-04-08', '2023-04-19', 4)
            ->andReturn($paginator);

        $controller = new GeleverdProductController($modelMock);
        $request = Request::create('/geleverde-producten', 'GET', [
            'start_datum' => '2023-04-08',
            'eind_datum' => '2023-04-19',
        ]);

        /** @var View $response */
        $response = $controller->index($request);

        $this->assertEquals('geleverde_producten.index', $response->getName());
        $data = $response->getData();
        $this->assertEmpty($data['validatieFouten']);
        $this->assertEquals('2023-04-08', $data['startDatum']);
        $this->assertEquals('2023-04-19', $data['eindDatum']);
        $this->assertCount(2, $data['producten']);
    }

    /**
     * Test 2 (Businesslogica validatie): Het filiaal van Jamin bestaat sinds 2022.
     * Een startdatum vóór 2022 moet server-side worden afgewezen met een foutmelding.
     */
    public function test_index_rejects_date_before_2022_business_rule(): void
    {
        /** @var ProductPerLeverancier&MockInterface $modelMock */
        $modelMock = Mockery::mock(ProductPerLeverancier::class);
        $modelMock->shouldNotReceive('getGeleverdeProductenPaginated');

        $controller = new GeleverdProductController($modelMock);
        $request = Request::create('/geleverde-producten', 'GET', [
            'start_datum' => '2021-05-01',
            'eind_datum' => '2023-04-19',
        ]);

        /** @var View $response */
        $response = $controller->index($request);

        $this->assertEquals('geleverde_producten.index', $response->getName());
        $data = $response->getData();
        $this->assertNotEmpty($data['validatieFouten']);
        $this->assertStringContainsString('2022', implode(' ', $data['validatieFouten']));
        $this->assertCount(0, $data['producten']);
    }

    /**
     * Test 3 (Scenario 02): Controleer of specificatie() de leveringen van Mintnopjes
     * en het totaal geleverde aantal (23 + 21 = 44) correct doorgeeft aan de view.
     */
    public function test_specificatie_returns_correct_view_with_product_deliveries_and_total(): void
    {
        $fakeLeveringen = [
            (object) [
                'ProductId' => 1,
                'ProductNaam' => 'Mintnopjes',
                'Barcode' => '8719587231278',
                'LeverancierId' => 1,
                'LeverancierNaam' => 'Venco',
                'ContactPersoon' => 'Bert van Linge',
                'Mobiel' => '06-28493827',
                'DatumLevering' => '2023-04-09',
                'Aantal' => 23,
            ],
            (object) [
                'ProductId' => 1,
                'ProductNaam' => 'Mintnopjes',
                'Barcode' => '8719587231278',
                'LeverancierId' => 1,
                'LeverancierNaam' => 'Venco',
                'ContactPersoon' => 'Bert van Linge',
                'Mobiel' => '06-28493827',
                'DatumLevering' => '2023-04-18',
                'Aantal' => 21,
            ],
        ];

        /** @var ProductPerLeverancier&MockInterface $modelMock */
        $modelMock = Mockery::mock(ProductPerLeverancier::class);
        $modelMock->shouldReceive('getSpecificatieProduct')
            ->once()
            ->with(1, '2023-04-08', '2023-04-19')
            ->andReturn($fakeLeveringen);

        $controller = new GeleverdProductController($modelMock);
        $request = Request::create('/geleverde-producten/1/specificatie', 'GET', [
            'start_datum' => '2023-04-08',
            'eind_datum' => '2023-04-19',
        ]);

        /** @var View $response */
        $response = $controller->specificatie($request, 1);

        $this->assertEquals('geleverde_producten.specificatie', $response->getName());
        $data = $response->getData();
        $this->assertEquals('Mintnopjes', $data['productInfo']->ProductNaam);
        $this->assertEquals(44, $data['totaalGeleverd']);
        $this->assertCount(2, $data['leveringen']);
    }
}
