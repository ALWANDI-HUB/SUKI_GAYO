<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Certification;
use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::published()
            ->with(['images' => fn($q) => $q->where('is_primary', true)])
            ->ordered()
            ->limit(3)
            ->get();

        $latestArticles = Article::published()
            ->latest()
            ->limit(3)
            ->get();

        $certifications = Certification::visible()
            ->limit(6)
            ->get();

        return view('public.home', compact(
            'featuredProducts',
            'latestArticles',
            'certifications'
        ));
    }
}
