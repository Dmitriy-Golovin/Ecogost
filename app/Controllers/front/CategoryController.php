<?php

namespace App\Controllers\front;

use App\Models\CategoryModel;

class CategoryController extends BaseFrontController
{
    public function index($id)
    {
		$categoryModel = new CategoryModel();
        $category = $categoryModel->find($id);
		
        if (empty($category)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $productListData = $categoryModel->getProductList($id);

		$data = [
			'title' => $category->title,
			'category' => $category,
            'productListData' => $productListData,
		];
		
        return view('front/category/index', array_merge($data, $this->requestData));
    }
}
