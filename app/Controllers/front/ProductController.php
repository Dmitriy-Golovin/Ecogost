<?php

namespace App\Controllers\front;

use App\Models\CategoryModel;
use App\Models\FileModel;
use App\Models\ImageSliderModel;
use App\Models\ProductModel;

class ProductController extends BaseFrontController
{
    public function index($id)
    {
		$productModel = new ProductModel();
		$product = $productModel->getProductData($id);

		if (empty($product)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

		$product->fileUrl = FileModel::preparePathToOpenFile($product->fileUrl, $product->fileType);
		$product->file_secondary = $productModel->getSecondaryFileList($product->product_id);

		return view('front/product/index', array_merge([
			'title' => $product->title,
			'product' => $product,
		], $this->requestData));
    }
}
