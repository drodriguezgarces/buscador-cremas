<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $offers = Offer::query()
            ->select('offers.*')
            ->selectRaw('CASE WHEN COALESCE(products.volume_ml, products.weight_g) > 0
                THEN offers.price * 100.0 / COALESCE(products.volume_ml, products.weight_g)
                END AS unit_price')
            ->join('products', 'products.id', '=', 'offers.product_id')
            ->with(['product', 'store'])
            ->when($q !== '', function ($query) use ($q) {
                // Cada palabra debe aparecer en el nombre o en la marca
                foreach (preg_split('/\s+/', $q) as $word) {
                    $query->where(fn ($w) => $w
                        ->where('products.name', 'like', "%{$word}%")
                        ->orWhere('products.brand', 'like', "%{$word}%"));
                }
            })
            ->orderByRaw('unit_price IS NULL')   // los que no tienen tamaño, al final
            ->orderBy('unit_price')
            ->paginate(50)
            ->withQueryString();

        return view('search', ['offers' => $offers, 'q' => $q]);
    }
}