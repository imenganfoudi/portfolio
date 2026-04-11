<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Hero; //
use App\Models\Product; 
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $hero = Hero::first();
        return view('front.page.index', compact('hero')); // ← zid compact
    }

    public function about()
    {
        return view('front.page.about');
    }

    public function portfolio()
    {
          $products = Product::with('category')->latest()->get();
    return view('front.page.portfolio', compact('products'));
    }

    public function portfolioDetails()
    {
        return view('front.page.portfolio-details');
    }

    public function resume()
    {
        return view('front.page.resume');
    }

    public function services()
    {
        return view('front.page.services');
    }

    public function contact()
    {
        return view('front.page.contact');
    }

    public function starterPage()
    {
        return view('front.page.starter-page');
    }

    public function hero()
    {
        return view('front.page.hero');
    }
}