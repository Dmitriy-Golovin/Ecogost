<?php

namespace App\Forms\back\product;

use App\Forms\BaseForm;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\FileModel;
use App\Libraries\DateAndTime\DateAndTime;

class ProductSearchForm extends BaseForm
{
	public $title;
	public $product_id;
	public $category_id;
	public $status;
    public $stock_from;
	public $stock_to;
	public $price_from;
	public $price_to;

	protected $validationRules = [
		'title' => 'permit_empty|string',
		'category_id' => 'permit_empty|iteger',
		'product_id' => 'permit_empty|integer',
		'status' => 'permit_empty|integer|in_list[1,2]',
        'stock_from' => 'permit_empty|integer',
		'stock_to' => 'permit_empty|integer',
		'price_from' => 'permit_empty|numeric',
		'price_to' => 'permit_empty|numeric',
	];

	public function search()
	{;
		$model = new ProductModel();

		$products = $model;
		$products = $products
			->select(ProductModel::table() . '.*')
			->select('categoryTable.title as category')
            ->select('fileTable.url')
			->join(CategoryModel::table() . ' as categoryTable',
				'categoryTable.category_id = ' . ProductModel::table() . '.category_id', 'left')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.item_id = ' . ProductModel::table() . '.product_id
                and fileTable.related_item = "' . FileModel::RELATED_ITEM_PRODUCT . '"
                and fileTable.importance_type = ' . FileModel::IMPORTANCE_TYPE_MAIN, 'left');

		if (!empty($this->title)) {
			$products->like(ProductModel::table() . '.title', $this->title);
		}

		if (!empty($this->category_id)) {
			$products->where(ProductModel::table() . '.category_id', $this->category_id);
		}

		if (!empty($this->status)) {
			$products->where(ProductModel::table() . '.status', $this->status);
		}

		if (!empty($this->price_from)) {
			$products->where(ProductModel::table() . '.price >=', $this->price_from);
		}

		if (!empty($this->price_to)) {
			$products->where(ProductModel::table() . '.price <=', $this->price_to);
		}

		if (!empty($this->stock_from)) {
			$products->where(ProductModel::table() . '.stock >=', $this->stock_from);
		}

		if (!empty($this->stock_to)) {
			$products->where(ProductModel::table() . '.stock <=', $this->stock_to);
		}
		
		$products = $products->orderBy('product_id', 'ASC')
			->withDeleted()
			->paginate(20, 'default');

		return [
			'searchResult' => $products,
			'pager' => $model->pager,
			'model' => $model,
			'form' => $this,
		];
	}
}