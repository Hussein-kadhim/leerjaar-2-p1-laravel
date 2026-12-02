<?php

namespace Tests\Unit\jamin;

use App\Http\Controllers\MagazijnController;
use App\Models\Magazijn;
use Illuminate\View\View;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class MagazijnControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_index_returns_correct_view_with_producten(): void
    {
        // Arrange: nep data alsof het uit de DB kwam
        $fakeProducten = [
            ['Id' => 1, 'Naam' => 'Mintnopjes', 'Barcode' => '8719587231278', 'VerpakkingsEenheid' => 5, 'AantalAanwezig' => 453],
            ['Id' => 2, 'Naam' => 'Schoolkrijt', 'Barcode' => '8719587326713', 'VerpakkingsEenheid' => 2.5, 'AantalAanwezig' => 400],
        ];

        // Arrange: mock van Magazijn model
        /** @var Magazijn&MockInterface $magazijnModelMock */
        $magazijnModelMock = Mockery::mock(Magazijn::class);

        $magazijnModelMock->shouldReceive('getMagazijnOverzicht')
            ->once()
            ->andReturn($fakeProducten);

        // Controller met mock injected (Dependency Injection)
        $controller = new MagazijnController($magazijnModelMock);

        // Act: voer de index() method uit
        /** @var View $response */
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
