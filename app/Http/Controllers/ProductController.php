<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function getAllProducts()
    {
        $allProducts = Product::all();
        $availableProducts = Product::where('status', 'available')->get();

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => [
                'all_products' => [
                    'count' => $allProducts->count(),
                    'items' => $allProducts->toArray(),
                ],
                'available_products' => [
                    'count' => $availableProducts->count(),
                    'items' => $availableProducts->toArray(),
                ],
            ]
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function addProduct()
    {
        $savedProduct = new Product();
        $savedProduct->name = 'Demo Product Save';
        $savedProduct->price = 49.99;
        $savedProduct->status = 'available';
        $savedProduct->category_id = Category::query()->value('id');
        $saved = $savedProduct->save();

        $createdProduct = Product::create([
            'name' => 'Demo Product Create',
            'price' => 79.50,
            'status' => 'available',
            'category_id' => Category::query()->value('id'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Products created successfully',
            'data' => [
                'saved_via_save' => [
                    'status' => $saved ? 'Success' : 'Failed',
                    'product' => $savedProduct->toArray(),
                ],
                'saved_via_create' => [
                    'status' => 'Success',
                    'product' => $createdProduct->toArray(),
                ],
            ]
        ], 201, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function updateProduct($id)
    {
        $product = Product::findOrFail($id);

        $product->name = $product->name . ' (updated-save)';
        $product->price = (float) $product->price + 1;
        $saved = $product->save();

        $updatedRows = Product::where('id', $id)->update([
            'status' => 'available',
            'price' => (float) $product->price + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => [
                'save_method' => [
                    'status' => $saved ? 'Success' : 'Failed',
                ],
                'update_method' => [
                    'status' => $updatedRows > 0 ? 'Success' : 'Failed',
                    'rows_affected' => $updatedRows,
                ],
                'updated_product' => Product::find($id)?->toArray(),
            ]
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        $deletedByMethod = $product->delete();
        $trashedByMethod = Product::withTrashed()->find($id)?->trashed() ?? false;

        $toDestroy = Product::create([
            'name' => 'Destroy temp product',
            'price' => 10,
            'status' => 'out_of_stock',
            'category_id' => Category::query()->value('id'),
        ]);

        $destroyCount = Product::destroy($toDestroy->id);
        $trashedByDestroy = Product::withTrashed()->find($toDestroy->id)?->trashed() ?? false;

        return response()->json([
            'success' => true,
            'message' => 'Delete operations completed',
            'data' => [
                'delete_method' => [
                    'status' => $deletedByMethod ? 'Success' : 'Failed',
                    'soft_deleted' => $trashedByMethod,
                ],
                'destroy_method' => [
                    'status' => $destroyCount > 0 ? 'Success' : 'Failed',
                    'soft_deleted' => $trashedByDestroy,
                ],
            ]
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function categoryProducts($category_id)
    {
        $category = Category::with('products')->findOrFail($category_id);

        return response()->json([
            'success' => true,
            'message' => 'Category products retrieved successfully',
            'data' => [
                'category' => $category->only(['id', 'name', 'description']),
                'products' => [
                    'count' => $category->products->count(),
                    'items' => $category->products->toArray(),
                ]
            ]
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function availableProducts()
    {
        $products = Product::available()->get();

        return response()->json([
            'success' => true,
            'message' => 'Available products retrieved successfully',
            'data' => [
                'count' => $products->count(),
                'items' => $products->toArray(),
            ]
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function priceFormatted()
    {
        $product = Product::firstOrCreate(
            ['name' => 'Formatted Price Product'],
            ['price' => 1000, 'status' => 'available', 'category_id' => Category::query()->value('id')]
        );

        return response()->json([
            'success' => true,
            'message' => 'Formatted price retrieved successfully',
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'raw_price' => $product->price,
                    'formatted_price' => $product->price_formatted,
                ]
            ]
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function paginatedProducts()
    {
        $products = Product::latest()->paginate(5);

        return view('products.paginated', compact('products'));
    }

    public function seedCategories()
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices'],
            ['name' => 'Books', 'description' => 'All kinds of books'],
            ['name' => 'Clothing', 'description' => 'Men & Women clothes'],
        ];

        $created = 0;
        foreach ($categories as $category) {
            $result = Category::firstOrCreate(['name' => $category['name']], $category);
            if ($result->wasRecentlyCreated) {
                $created++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Categories seeded successfully',
            'data' => [
                'total_categories' => Category::count(),
                'newly_created' => $created,
                'categories' => Category::all()->toArray(),
            ]
        ], 201, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function seedProducts()
    {
        $electronicsId = Category::where('name', 'Electronics')->value('id');
        $booksId = Category::where('name', 'Books')->value('id');
        $clothingId = Category::where('name', 'Clothing')->value('id');

        Product::firstOrCreate([
            'name' => 'iPhone 15',
        ], [
            'price' => 1200,
            'status' => 'available',
            'category_id' => $electronicsId,
        ]);

        Product::firstOrCreate([
            'name' => 'Laravel Book',
        ], [
            'price' => 30,
            'status' => 'available',
            'category_id' => $booksId,
        ]);

        Product::firstOrCreate([
            'name' => 'T-Shirt',
        ], [
            'price' => 20,
            'status' => 'out_of_stock',
            'category_id' => $clothingId,
        ]);

        return ['message' => 'Products added'];
    }
}
