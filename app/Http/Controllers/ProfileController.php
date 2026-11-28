<?php

namespace App\Http\Controllers;

use App\Models\PublicProfile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = PublicProfile::orderBy('id')->first();

        return view('profile', compact('user'));
    }
}
