<?php

namespace App\Repositories;

use App\Interfaces\CategoryRepositoryInterface;
use App\Interfaces\SubCategoryRepositoryInterface;
use App\Models\Category;
use App\Models\SubCategory;

class SubCategoryRepository implements SubCategoryRepositoryInterface
{

    private $subCategory;

    public function __construct(SubCategory $subCategory)
    {
        $this->subCategory = $subCategory;
    }

    public function index($request)
    {
        return  $this->subCategory->with(['category', 'products'])->paginate(10);
    }

    public function create($request)
    {
        $subCategory = SubCategory::create([
            'category_id' => $request['category_id'],
            'name' => $request['name']
        ]);

        return $subCategory;
    }

    public function detail($request)
    {
        return  $this->subCategory->with(['category', 'products'])->where('id', $request['id'])->first();
    }

    public function update($request)
    {
        $subCategory = $this->subCategory->where('id', $request['id'])->first();
        $subCategory->name = $request['name'];
        $subCategory->save();
        return $subCategory;
    }

    public function delete($request)
    {
        $category =  $this->subCategory->findOrFail($request['id']);
        $category->delete();
    }
}
