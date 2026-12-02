<?php

namespace Tests\Unit\jamin;

use Tests\TestCase;
use Mockery;
use App\Http\Controllers\MagazijnController;
use App\Models\Magazijn;

class MagazijnControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_index_returns_correct_view_with_producten()
    {
        // Arrange: nep data alsof het uit de DB kwam
        $fakeProducten = [
            ['Id' => 1, 'Naam' => 'Mintnopjes', 'Barcode' => '8719587231278', 'VerpakkingsEenheid' => 5, 'AantalAanwezig' => 453],
            ['Id' => 2, 'Naam' => 'Schoolkrijt', 'Barcode' => '8719587326713', 'VerpakkingsEenheid' => 2.5, 'AantalAanwezig' => 400],
        ];

        // Arrange: mock van Magazijn model
        $magazijnModelMock = Mockery::mock(Magazijn::class);

        $magazijnModelMock->shouldReceive('getMagazijnOverzicht')
            ->once()
            ->andReturn($fakeProducten);

        // Controller met mock injected (Dependency Injection)
        $controller = new MagazijnController($magazijnModelMock);

        // Act: voer de index() method uit
        $response = $controller->index();

        // Assert: controleer of de juiste view wordt geretourneerd
        $this->assertEquals('magazijn.index', $response->getName());

        // Assert: controleer of de juiste data aan de view wordt doorgegeven
        $data = $response->getData();
        $this->assertEquals($fakeProducten, $data['producten']);
        $this->assertIsArray($data['producten']);
        $this->assertCount(2, $data['producten']);
    }
}
