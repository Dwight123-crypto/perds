<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Service;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('main.home', [
            'services' => Service::with('media')->latest()->take(12)->get(),
        ]);
    }

    public function about()
    {
        return view('main.about');
    }

    public function faqs()
    {
        return view('main.faqs');
    }
}