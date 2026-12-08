<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:150'],
            'category'    => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:1000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999'],
        ];
    }

    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('admin.catalog.index', compact('products'));
    }

    public function create()
    {
        return view('admin.catalog.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        Product::create($data);

        return redirect()->route('admin.catalog.index')
            ->with('success', 'Catalog item created.');
    }

    public function edit(Product $product)
    {
        return view('admin.catalog.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());
        $product->update($data);

        return redirect()->route('admin.catalog.index')
            ->with('success', 'Catalog item updated.');
    }

    // Confirmation page shown before deleting
    public function confirmDelete(Product $product)
    {
        return view('admin.catalog.confirm-delete', compact('product'));
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.catalog.index')
            ->with('success', 'Catalog item deleted.');
    }
}
