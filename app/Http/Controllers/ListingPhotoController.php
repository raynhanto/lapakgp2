<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingPhotoController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'filepond' => ['required', 'file', 'image', 'max:5120', 'mimes:jpeg,png,webp'],
        ]);

        $file = $request->file('filepond');
        $tempName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('temp', $tempName, 'local');

        return response($tempName, 200);
    }

    public function revert(Request $request)
    {
        $tempName = $request->getContent();
        if ($tempName && preg_match('/^[\w\-]+\.\w+$/', $tempName)) {
            $path = storage_path('app/temp/' . $tempName);
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        return response('', 200);
    }
}
