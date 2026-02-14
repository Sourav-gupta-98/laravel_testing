<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use App\Models\ProductImage;

class ProductRepository implements ProductRepositoryInterface
{

    private $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function index($request)
    {
        return  $this->product->with(['category', 'subCategory', 'images'])->paginate(10);
    }

    public function create($request)
    {
        $product = Product::create([
            'category_id' => $request['category_id'],
            'sub_category_id' => $request['sub_category_id'],
            'name' => $request['name'],
            'price' => $request['price'],
        ]);

        if ($request['images']) {
            foreach ($request['images'] as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path
                ]);
            }
        }
        return $product;
    }

    public function detail($request)
    {
        return  $this->product->with(['category', 'subCategory', 'images'])->where('id', $request['id'])->first();
    }

    public function update($request)
    {
        $product = $this->product->where('id', $request['id'])->first();
        $product->category_id = $request['category_id'];
        $product->sub_category_id = $request['sub_category_id'];
        $product->name = $request['name'];
        $product->price = $request['price'];
        $product->save();
        if ($request['images']) {
            foreach ($request['images'] as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path
                ]);
            }
        }
        return $product;
    }

    public function delete($request)
    {
        $category =  $this->product->findOrFail($request['id']);
        $category->delete();
    }
}
