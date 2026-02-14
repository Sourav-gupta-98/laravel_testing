<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    private $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function create(CreateProductRequest $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $product = $this->productRepository->create($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'data created',
                'data' => $product
            ]);
        } catch (\Exception $e) {
            $response = response()->json([
                'status' => false,
                'message' => 'something went wrong! ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
        return $response;
    }

    public function index(Request $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $product = $this->productRepository->index($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'data found',
                'data' => $product
            ]);
        } catch (\Exception $e) {
            $response = response()->json([
                'status' => false,
                'message' => 'something went wrong! ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
        return $response;
    }

    public function detail(Request $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $product = $this->productRepository->detail($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'detail data',
                'data' => $product
            ]);
        } catch (\Exception $e) {
            $response = response()->json([
                'status' => false,
                'message' => 'something went wrong! ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
        return $response;
    }

    public function update(UpdateProductRequest $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $product = $this->productRepository->update($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'detail data',
                'data' => $product
            ]);
        } catch (\Exception $e) {
            $response = response()->json([
                'status' => false,
                'message' => 'something went wrong! ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
        return $response;
    }



    public function delete(Request $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $this->productRepository->delete($inputs);
            return response()->json(['message' => 'Product deleted successfully']);
        } catch (\Exception $e) {
            $response = response()->json([
                'status' => false,
                'message' => 'something went wrong! ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
        return $response;
    }
}
