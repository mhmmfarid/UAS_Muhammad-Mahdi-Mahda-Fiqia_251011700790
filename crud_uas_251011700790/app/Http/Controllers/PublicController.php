<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedKategori = (string) $request->query('kategori', '');

        $query = Dessert::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_dessert', 'like', "%{$search}%")
                    ->orWhere('komposisi', 'like', "%{$search}%")
                    ->orWhere('id_dessert', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($selectedKategori !== '' && in_array($selectedKategori, Dessert::KATEGORI, true)) {
            $query->where('kategori', $selectedKategori);
        } else {
            $selectedKategori = '';
        }

        $desserts = $query->orderBy('id_dessert')->get();
        $categories = Dessert::KATEGORI;
        $totalDesserts = Dessert::count();

        $categoryCounts = Dessert::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        return view('public.index', compact(
            'desserts',
            'categories',
            'selectedKategori',
            'search',
            'totalDesserts',
            'categoryCounts'
        ));
    }

    public function show(Dessert $dessert): View
    {
        $relatedDesserts = Dessert::where('id', '!=', $dessert->id)
            ->orderByRaw('CASE WHEN kategori = ? THEN 0 ELSE 1 END', [$dessert->kategori])
            ->orderBy('id_dessert')
            ->take(3)
            ->get();

        return view('public.show', compact('dessert', 'relatedDesserts'));
    }
}
