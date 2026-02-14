<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Interfaces\CategoryRepositoryInterface;

use Illuminate\Http\Request;

class CategoryController extends Controller
{

    private $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function create(CreateCategoryRequest $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $category = $this->categoryRepository->create($inputs);

            $response = response()->json([
                'status' => true,
                'message' => 'data created successfully',
                'data' => $category
            ], 200);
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
            $category = $this->categoryRepository->index($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'data found',
                'data' => $category
            ], 200);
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
            $category = $this->categoryRepository->detail($inputs);
            $response =  response()->json([
                'status' => true,
                'message' => 'detail found',
                'data' => $category
            ], 200);
        } catch (\Exception $e) {
            $response = response()->json([
                'status' => false,
                'message' => 'something went wrong! ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
        return $response;
    }

    public function update(UpdateCategoryRequest $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $category = $this->categoryRepository->update($inputs);
            $response =  response()->json([
                'status' => true,
                'message' => 'data updated',
                'data' => $category
            ], 200);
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
            $this->categoryRepository->delete($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'Category deleted successfully',
                'data' => null
            ], 200);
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
