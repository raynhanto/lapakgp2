<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['user', 'coverPhoto']);

        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                $query->where('is_approved', false)->where('status', 'active');
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $listings = $query->latest()->paginate(20)->withQueryString();

        return view('admin.listings.index', compact('listings'));
    }

    public function pending()
    {
        $listings = Listing::with(['user', 'coverPhoto'])
            ->where('is_approved', false)
            ->where('status', 'active')
            ->latest()
            ->paginate(20);

        return view('admin.listings.pending', compact('listings'));
    }

    public function show(Listing $listing)
    {
        $listing->load(['user.primaryAddress', 'photos']);
        return view('admin.listings.show', compact('listing'));
    }

    public function approve(Listing $listing)
    {
        $listing->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Iklan berhasil disetujui.');
    }

    public function reject(Listing $listing)
    {
        $listing->update(['status' => 'deleted']);
        return back()->with('success', 'Iklan ditolak.');
    }

    public function markSold(Listing $listing)
    {
        $listing->update(['status' => 'sold', 'sold_at' => now()]);
        return back()->with('success', 'Iklan ditandai terjual.');
    }

    public function destroy(Listing $listing)
    {
        $listing->update(['status' => 'deleted']);
        return back()->with('success', 'Iklan dihapus.');
    }
}
