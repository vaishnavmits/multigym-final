<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;

class LandingPageController extends Controller
{
    public function home()
    {
        return view('platform.landing.home');
    }

    public function features()
    {
        return view('platform.landing.features');
    }

    public function pricing()
    {
        return view('platform.landing.pricing');
    }

    public function demo()
    {
        return redirect()->route('platform.demo-login');
    }

    public function about()
    {
        return view('platform.landing.about');
    }

    public function contact()
    {
        return view('platform.landing.contact');
    }

    public function faq()
    {
        return view('platform.landing.faq');
    }

    public function login()
    {
        return view('platform.auth.login');
    }
}
