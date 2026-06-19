<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        // Category can come from route default (e.g. /preloved) or query string
        $activeCategory = $request->get('category') ?: $request->route('category');

        $query = Listing::with(['user.primaryAddress', 'coverPhoto'])
            ->where('is_approved', true)
            ->where('status', '!=', 'deleted');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sq) use ($q) {
                $sq->where('title', 'like', "%$q%")
                   ->orWhere('description', 'like', "%$q%");
            });
        }

        if ($activeCategory) {
            $query->where('category', $activeCategory);
        }

        if ($request->filled('subcategory')) {
            $query->where('subcategory', $request->subcategory);
        }

        $sort = $request->get('sort', 'terbaru');
        $query = match($sort) {
            'harga_asc'  => $query->orderBy('price'),
            'harga_desc' => $query->orderByDesc('price'),
            default      => $query->latest(),
        };

        $listings = $query->paginate(12)->withQueryString();

        $subcategories = Subcategory::when($activeCategory, fn($q) => $q->where('category', $activeCategory))
            ->orderBy('sort_order')
            ->get();

        $stats = [
            'active'  => Listing::where('is_approved', true)->where('status', 'active')->count(),
            'sold'    => Listing::where('status', 'sold')->count(),
            'sellers' => \App\Models\User::where('role', 'member')->where('is_active', true)->count(),
        ];

        return view('listings.index', compact('listings', 'subcategories', 'stats', 'activeCategory'));
    }

    public function show(Request $request, $id)
    {
        $listing = Listing::with(['user.primaryAddress', 'photos'])->findOrFail($id);

        if (!$listing->is_approved || $listing->status === 'deleted') {
            abort(404);
        }

        $waMessage = urlencode("Halo, saya tertarik dengan iklan [{$listing->title}] di Lapak Golden Park 2");
        $waNumber = $listing->contact_wa;
        if (!Str::startsWith($waNumber, '62')) {
            $waNumber = '62' . ltrim($waNumber, '0');
        }

        return view('listings.show', compact('listing', 'waMessage', 'waNumber'));
    }

    public function create()
    {
        $subcategories = Subcategory::orderBy('category')->orderBy('sort_order')->get()->groupBy('category');
        return view('listings.create', compact('subcategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category'    => ['required', 'in:preloved,jualan,jasa'],
            'subcategory' => ['required', 'string'],
            'title'       => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
            'price'       => ['nullable', 'integer', 'min:0'],
            'price_label' => ['nullable', 'string', 'max:50'],
            'contact_wa'  => ['required', 'string', 'max:20'],
            'photos'      => ['nullable', 'array', 'max:8'],
            'photos.*'    => ['string'],
        ]);

        $listing = Listing::create([
            'user_id'     => Auth::id(),
            'category'    => $validated['category'],
            'subcategory' => $validated['subcategory'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'price'       => $validated['price'] ?? null,
            'price_label' => $validated['price_label'] ?? null,
            'status'      => 'active',
            'contact_wa'  => preg_replace('/[^0-9]/', '', $validated['contact_wa']),
            'is_approved' => false,
            'api_token'   => Str::random(64),
        ]);

        if (!empty($validated['photos'])) {
            $this->movePhotosFromTemp($listing, $validated['photos']);
        }

        return redirect()->route('dashboard')->with('success', 'Iklan berhasil dipasang! Menunggu persetujuan admin.');
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);
        $subcategories = Subcategory::orderBy('category')->orderBy('sort_order')->get()->groupBy('category');
        return view('listings.edit', compact('listing', 'subcategories'));
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        $validated = $request->validate([
            'category'    => ['required', 'in:preloved,jualan,jasa'],
            'subcategory' => ['required', 'string'],
            'title'       => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
            'price'       => ['nullable', 'integer', 'min:0'],
            'price_label' => ['nullable', 'string', 'max:50'],
            'contact_wa'  => ['required', 'string', 'max:20'],
            'photos'      => ['nullable', 'array', 'max:8'],
            'photos.*'    => ['string'],
        ]);

        $listing->update([
            'category'    => $validated['category'],
            'subcategory' => $validated['subcategory'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'price'       => $validated['price'] ?? null,
            'price_label' => $validated['price_label'] ?? null,
            'contact_wa'  => preg_replace('/[^0-9]/', '', $validated['contact_wa']),
        ]);

        if (!empty($validated['photos'])) {
            $listing->photos()->delete();
            $this->movePhotosFromTemp($listing, $validated['photos']);
        }

        return redirect()->route('dashboard')->with('success', 'Iklan berhasil diperbarui.');
    }

    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);
        $listing->update(['status' => 'deleted']);
        return redirect()->route('dashboard')->with('success', 'Iklan berhasil dihapus.');
    }

    public function markSold(Listing $listing)
    {
        $this->authorize('markSold', $listing);
        $listing->update(['status' => 'sold', 'sold_at' => now()]);
        return back()->with('success', 'Iklan ditandai sebagai terjual.');
    }

    private function movePhotosFromTemp(Listing $listing, array $tempFiles): void
    {
        $manager = new ImageManager(new Driver());

        foreach ($tempFiles as $i => $tempName) {
            $tempPath = storage_path('app/temp/' . $tempName);
            if (!file_exists($tempPath)) {
                continue;
            }

            $destDir = 'listings/' . $listing->id;
            Storage::disk('public')->makeDirectory($destDir);

            $filename = Str::uuid() . '.webp';
            $destPath = $destDir . '/' . $filename;

            $image = $manager->read($tempPath);
            $image->scaleDown(1200, 1200);
            $image->toWebp(80)->save(Storage::disk('public')->path($destPath));

            @unlink($tempPath);

            ListingPhoto::create([
                'listing_id' => $listing->id,
                'file_path'  => $destPath,
                'sort_order' => $i,
                'is_cover'   => $i === 0,
            ]);
        }
    }
}
