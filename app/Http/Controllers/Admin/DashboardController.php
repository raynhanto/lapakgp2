<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_listings' => Listing::where('status', '!=', 'deleted')->count(),
            'pending'        => Listing::where('is_approved', false)->where('status', 'active')->count(),
            'active'         => Listing::where('is_approved', true)->where('status', 'active')->count(),
            'sold'           => Listing::where('status', 'sold')->count(),
            'total_members'  => User::where('role', 'member')->count(),
        ];

        $pending = Listing::with(['user', 'coverPhoto'])
            ->where('is_approved', false)
            ->where('status', 'active')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'pending'));
    }
}
