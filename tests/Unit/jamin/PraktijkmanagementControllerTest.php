<?php

namespace Tests\Unit\jamin;

use App\Http\Controllers\PraktijkmanagementController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class PraktijkmanagementControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_manageUserroles_returns_correct_view_with_users(): void
    {
        // Arrange: nep ingelogde user id
        Auth::shouldReceive('id')
            ->once()
            ->andReturn(4);

        // Arrange: nep data alsof het uit de DB kwam
        $fakeUsers = [
            ['Id' => 1, 'name' => 'Tandarts', 'email' => 'tandarts@smilepro.nl', 'rolename' => 'tandarts'],
            ['Id' => 2, 'name' => 'Mondhygienist', 'email' => 'mondhygienist@smilepro.nl', 'rolename' => 'mondhygienist'],
        ];

        // Arrange: mock van User model
        /** @var User&MockInterface $userModelMock */
        $userModelMock = Mockery::mock(User::class);

        $userModelMock->shouldReceive('sp_GetAllUsers')
            ->once()
            ->with(4)
            ->andReturn($fakeUsers);

        // Controller met mock injected
        $controller = new PraktijkmanagementController($userModelMock);

        // Act: voer method uit
        /** @var View $response */
        $response = $controller->manageUserroles();

        // Assert: view is correct
        $this->assertEquals('Praktijkmanagement.userroles', $response->getName());

        // Assert: view data is correct
        $data = $response->getData();
        $this->assertEquals('Gebruikersrollen', $data['title']);
        $this->assertIsArray($data['users']);
        $this->assertCount(2, $data['users']);
    }
}
