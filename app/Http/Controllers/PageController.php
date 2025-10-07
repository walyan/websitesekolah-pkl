<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function beranda() { return view('beranda'); }
    public function tentang() { return view('tentang'); }
    public function program() { return view('program'); }
    public function alumni() { return view('alumni'); }
    public function hubungi() { return view('hubungi'); }
}
