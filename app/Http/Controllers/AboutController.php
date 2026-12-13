<?php

namespace App\Http\Controllers;

use App\Models\Certification;

class AboutController extends Controller
{
    public function index()
    {
        $certifications = Certification::visible()->get();

        return view('public.about', compact('certifications'));
    }
}
