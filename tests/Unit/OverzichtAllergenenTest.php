<?php

namespace Tests\Unit;

use App\Http\Controllers\AllergeenController;
use App\Models\Allergeen;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class OverzichtAllergenenTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test 1: Controleer of overzicht() de juiste view retourneert
     * met gepagineerde producten en de allergenenlijst (Scenario 01).
     */
    public function test_overzicht_returns_correct_view_with_paginated_products(): void
    {
        // 1. Arrange: Nep gepagineerde producten
        $fakeProducts = collect([
            (object) [
                'ProductId' => 12,
                'ProductNaam' => 'Kruis Drop',
                'AllergeenId' => 4,
                'AllergeenNaam' => 'Lactose',
                'Omschrijving' => 'Dit product bevat lactose',
                'AantalAanwezig' => 467,
            ],
            (object) [
                'ProductId' => 14,
                'ProductNaam' => 'Drop ninja’s',
                'AllergeenId' => 5,
                'AllergeenNaam' => 'Soja',
                'Omschrijving' => 'Dit product bevat soja',
                'AantalAanwezig' => null,
            ],
        ]);

        $paginator = new LengthAwarePaginator($fakeProducts, 2, 4, 1);

        // Mock van Allergeen model met method getProductAllergenenPaginated
        /** @var Allergeen&MockInterface $allergeenMock */
        $allergeenMock = Mockery::mock(Allergeen::class);
        $allergeenMock->shouldReceive('getProductAllergenenPaginated')
            ->once()
            ->with(4, 4)
            ->andReturn($paginator);

        // Controller met mock geïnjecteerd
        $controller = new AllergeenController($allergeenMock);

        // Request simuleren met optionele filter
        $request = Request::create('/allergeen-overzicht', 'GET', ['allergeen_id' => 4]);

        // 2. Act: Roep overzicht() aan
        /** @var View $response */
        $response = $controller->overzicht($request);

        // 3. Assert: Controleer view naam
        $this->assertEquals('allergeen.overzicht', $response->getName());

        // Assert: Controleer view data variabelen
        $data = $response->getData();
        $this->assertArrayHasKey('producten', $data);
        $this->assertArrayHasKey('allergenen', $data);
        $this->assertArrayHasKey('geselecteerdAllergeenId', $data);
        $this->assertEquals(4, $data['geselecteerdAllergeenId']);
        $this->assertCount(2, $data['producten']);
    }

    /**
     * Test 2: Controleer of leverancierDetails() correct detecteert
     * wanneer een leverancier géén adresgegevens heeft (Scenario 03: Hom Ken Food).
     */
    public function test_leverancierDetails_detects_missing_address_correctly(): void
    {
        // 1. Arrange: Nep leverancier data ZONDER adres (ContactId = null, Stad = null)
        $fakeLeverancierNoAddress = (object) [
            'ProductId' => 14,
            'ProductNaam' => 'Drop ninja’s',
            'LeverancierId' => 7,
            'LeverancierNaam' => 'Hom Ken Food',
            'ContactPersoon' => 'Hom Ken',
            'Mobiel' => '06-23458477',
            'ContactId' => null,
            'Stad' => null,
            'Straat' => null,
            'Huisnummer' => null,
            'Postcode' => null,
        ];

        // Mock van Allergeen model
        /** @var Allergeen&MockInterface $allergeenMock */
        $allergeenMock = Mockery::mock(Allergeen::class);
        $allergeenMock->shouldReceive('getLeverancierDetailsByProductId')
            ->once()
            ->with(14)
            ->andReturn($fakeLeverancierNoAddress);

        // Controller met mock via constructor Dependency Injection
        $controller = new AllergeenController($allergeenMock);

        // 2. Act: Roep leverancierDetails(14) aan
        /** @var View $response */
        $response = $controller->leverancierDetails(14);

        // 3. Assert: Controleer view naam
        $this->assertEquals('allergeen.leverancier', $response->getName());

        // Assert: heeftAdres moet false zijn (Scenario 03: "Er is zijn geen adresgegevens bekent")
        $data = $response->getData();
        $this->assertFalse($data['heeftAdres']);
        $this->assertEquals('Hom Ken Food', $data['leverancier']->LeverancierNaam);
    }
}
