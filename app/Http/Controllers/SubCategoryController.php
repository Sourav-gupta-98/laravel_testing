<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSubCategoryRequest;
use App\Http\Requests\UpdateSubCategoryRequest;
use App\Interfaces\SubCategoryRepositoryInterface;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{

    private $subCategoryRepository;

    public function __construct(SubCategoryRepositoryInterface $subCategoryRepository)
    {
        $this->subCategoryRepository = $subCategoryRepository;
    }

    public function create(CreateSubCategoryRequest $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $subCategory = $this->subCategoryRepository->create($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'data created',
                'data' => $subCategory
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
            $subCategory = $this->subCategoryRepository->index($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'data found',
                'data' => $subCategory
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
            $subCategory = $this->subCategoryRepository->detail($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'detail data',
                'data' => $subCategory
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

    public function update(UpdateSubCategoryRequest $request)
    {
        try {
            $inputs = array_merge_recursive(
                $request->all(),
                $request->header(),
                $request->route()->parameters()
            );
            $subCategory = $this->subCategoryRepository->update($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'Sub-Category Updated',
                'data' => $subCategory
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
            $this->subCategoryRepository->delete($inputs);
            $response = response()->json([
                'status' => true,
                'message' => 'Sub-Category deleted successfully',
                'data' => null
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
}
