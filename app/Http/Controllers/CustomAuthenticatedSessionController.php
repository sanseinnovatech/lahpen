<?php
// In app/Http/Controllers/CustomAuthenticatedSessionController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class CustomAuthenticatedSessionController extends Controller
{
    public function store(Request $request, LoginResponseContract $response)
    {
        // Authenticate the user
        return $response->toResponse($request)->setTargetUrl('/admin/dashboard');
    }
}
