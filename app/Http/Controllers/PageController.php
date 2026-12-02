<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('public.pages.about');
    }

    public function contact(): View
    {
        return view('public.pages.contact');
    }

    public function disclaimer(): View
    {
        return view('public.pages.disclaimer');
    }

    public function bmi(): View
    {
        return view('public.tools.bmi');
    }

    public function immunization(): View
    {
        return view('public.tools.immunization');
    }
}
