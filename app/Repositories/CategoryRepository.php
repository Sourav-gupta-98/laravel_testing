<?php

namespace App\Repositories;

use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{

    private $category;

    public function __construct(Category $category)
    {
        $this->category = $category;
    }

    public function index($request)
    {
        return  $this->category->with(['subCategories', 'products'])->paginate(10);
    }

    public function create($request)
    {
        return  $this->category->create([
            'name' => $request['name']
        ]);
    }

    public function detail($request)
    {
        return  $this->category->with(['subCategories', 'products'])->where('id', $request['id'])->first();
    }

    public function update($request)
    {
        $category =  $this->category->where('id', $request['id'])->first();
        $category->name =  $request['name'];
        $category->save();
        return $category;
    }

    public function delete($request)
    {
        $category =  $this->category->findOrFail($request['id']);
        $category->delete();
    }
}
