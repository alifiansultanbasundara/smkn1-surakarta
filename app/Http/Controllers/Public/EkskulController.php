<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use Illuminate\View\View;

class EkskulController extends Controller
{
    public function index(): View
    {
        $ekskulList = Ekstrakurikuler::query()
            ->with('pembina')
            ->aktif()
            ->orderBy('nama')
            ->get();

        return view('public.ekstrakurikuler', compact('ekskulList'));
    }
}
