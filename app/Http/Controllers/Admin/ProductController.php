<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::ordered()->paginate(config('admin.per_page')),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product(['is_active' => true, 'is_featured' => true])]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image'] = ImageStore::store($request->file('image'), 'products', 2000, null, 82, $data['name']);

        $product = Product::create($data);

        return redirect()->route('admin.products.index')->with('status', "Product “{$product->name}” created.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', ['product' => $product]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = ImageStore::store($request->file('image'), 'products', 2000, null, 82, $data['name']);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', "Product “{$product->name}” updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', "Product “{$product->name}” deleted.");
    }
}
