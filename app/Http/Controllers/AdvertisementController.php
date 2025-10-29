<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdvertisementRequest;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
public function store(StoreAdvertisementRequest $request)
    {
        $path = $request->file('image')->store('ads', 'public');

        $ad = Advertisement::create([
            'title' => $request->title,
            'image_path' => $path,
        ]);

        $response_data = [
            'message' => 'Advertisement created successfully',
            'advertisement' => $ad,
            'code' => [
                'index' => route('ads.index', ['id' => $ad->id]), // Ensure this route exists
                'script' => asset("ads/scripts.js"),              // Ensure this asset exists
            ],
        ];

        // Create the JSON response and add the header
        return response()->json($response_data)
                         ->header('Access-Control-Allow-Origin', 'http://localhost:3000');
    }

    public function dashboard()
    {
        $ads = Advertisement::latest()->get();

        return view('dashboard', compact('ads'));
    }

    public function index($id)
    {
        $ad = Advertisement::findOrFail($id);
        return view('ads.index', compact('ad'));
    }
}
