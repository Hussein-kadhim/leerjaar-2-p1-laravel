<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PraktijkmanagementController extends Controller
{
    private $userModel;

    public function __construct(User $userModel)
    {
        // $this->userModel = new User();
        $this->userModel = $userModel;
    }

    public function manageUserroles()
    {
        // Het Id dat we meegeven wordt niet meegenomen in de select. Alle andere gebruikers wel.
        $users = $this->userModel->sp_GetAllUsers(Auth::id());

        // De return waarde voor de view
        return view('Praktijkmanagement.userroles', [
            'title' => 'Gebruikersrollen',
            'users' => $users,
        ]);
    }
}
