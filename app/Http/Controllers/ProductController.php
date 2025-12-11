<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $url = "https://fakestoreapi.com/products";
        $response = Http::get($url);

        if (! $response->successful()) {
            return response()->json([
                'error' => 'Failed to fetch data from external API'
            ], 500);
        }

        $externalData = $response->json();
        $this->importProducts($externalData);


        return Inertia::render('Home', [
            'apiData' => $externalData,
        ]);
    }

    /**
     * Import products from external source
     */
    private function importProducts(array $externalData)
    {
        foreach ($externalData as $productData) {

            //  Validate
            $validator = Validator::make($productData, [
                'id'             => 'required|numeric',
                'title'          => 'required|string',
                'price'          => 'required|numeric',
                'description'    => 'required|string',
                'category'       => 'required|string',
                'image'          => 'required|string',
                'rating.rate'    => 'required|numeric',
                'rating.count'   => 'required|numeric',
            ]);

            if ($validator->fails()) {
                continue; // Skip invalid record
            }

            // Create category automatically if not exists
            $category = Category::firstOrCreate(
                ['name' => $productData['category']]
            );

            //  Prepare insert fields
            $fields = [
                'id'          => $productData['id'],
                'title'       => $productData['title'],
                'price'       => $productData['price'],
                'description' => $productData['description'],
                'category_id' => $category->id,
                'image'       => $productData['image'],
                'rate'        => $productData['rating']['rate'],
                'count'       => $productData['rating']['count'],
            ];

            // Insert safely
            try {
                Product::updateOrCreate(
                    ['id' => $fields['id']], // prevent duplicate primary keys
                    $fields
                );
            } catch (Exception $e) {
                continue;
            }
        }
    }

    public function product_dashboard()
    {
        $query = Product::with('category')
            ->filter(request(['search']));

        // Category filter
        if ($categoryId = request('category')) {
            $query->where('category_id', $categoryId);
        }

        // Sort by price
        if ($sort = request('sort')) {
            $query->orderBy('price', $sort === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(10)->withQueryString();

        // Get all categories for filter dropdown
        $categories = Category::all(['id', 'name']);

        return Inertia::render('Product/index', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }



    public function show(Product $product)
    {

        return Inertia::render('Product/show', [
            'product' => $product,
            'category' => $product->category->only(['name', 'id']),
        ]);
    }

    public function edit(product $product)
    {
        return Inertia::render('Product/Edit', [
            'product' => $product,
            'category' => $product->category->only(['name', 'id']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // Validate the incoming request
        $fields = $request->validate([
            'title'       => 'required|string',
            'price'       => 'required|numeric',
            'description' => 'required|string',
            'category'    => 'required|string',
            'image'       => 'nullable|string', // just a URL
            'count'       => 'required|numeric',
        ]);

        // Update the product
        $product->update($fields);

        return redirect()
            ->route('product.dashboard')
            ->with('status', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {

        // if ($product->image) {
        //     Storage::disk('public')->delete($product->image);
        // }

        $product->delete();
        return redirect()->route('product.dashboard')->with('status', 'product deleted succesfully.');
    }
}
