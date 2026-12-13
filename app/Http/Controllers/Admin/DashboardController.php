<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Certification;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products'     => Product::count(),
            'published_products' => Product::published()->count(),
            'total_articles'     => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_certs'        => Certification::count(),
            'active_certs'       => Certification::where('status', 'active')->count(),
        ];

        $recentProducts = Product::latest()->limit(5)->get();
        $recentArticles = Article::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'recentArticles'));
    }
}
