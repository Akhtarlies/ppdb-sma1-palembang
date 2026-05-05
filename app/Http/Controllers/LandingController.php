<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function index()
    {
        return view('pages.landing');
    }

    public function informasi()
    {
        return view('pages.informasi');
    }

    public function alurPendaftaran()
    {
        return view('pages.alur-pendaftaran');
    }

    public function kontak()
    {
        return view('pages.kontak');
    }
}