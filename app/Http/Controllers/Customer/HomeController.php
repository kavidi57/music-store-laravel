<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch best selling albums (for now, just random 4)
        $bestSelling = Album::inRandomOrder()->take(4)->get();
        // Fetch new releases (latest 6)
        $newReleases = Album::latest('release_date')->take(6)->get();

        return view('customer.home', compact('bestSelling', 'newReleases'));
    }
}
