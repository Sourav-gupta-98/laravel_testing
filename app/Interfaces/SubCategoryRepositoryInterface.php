<?php

namespace App\Interfaces;

interface SubCategoryRepositoryInterface
{
    public function index($request);
    public function create($request);
    public function detail($request);
    public function update($request);
    public function delete($request);
}
