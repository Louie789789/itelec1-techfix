<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogApiController extends Controller
{
    // GET /api/catalog  (optional: ?search=ssd&category=Upgrades)
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $term = $request->input('search');
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $items = $query->orderBy('name')
            ->get(['id', 'name', 'category', 'description', 'price'])
            ->map(fn ($p) => [
                'id'          => $p->id,
                'name'        => $p->name,
                'category'    => $p->category,
                'description' => $p->description,
                'price'       => (float) $p->price,
            ])
            ->values();

        return response()->json([
            'count' => $items->count(),
            'data'  => $items,
        ]);
    }
}
