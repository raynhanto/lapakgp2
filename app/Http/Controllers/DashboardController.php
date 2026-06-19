<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $listings = Listing::with('coverPhoto')
            ->where('user_id', Auth::id())
            ->where('status', '!=', 'deleted')
            ->latest()
            ->paginate(12);

        return view('dashboard.index', compact('listings'));
    }
}
