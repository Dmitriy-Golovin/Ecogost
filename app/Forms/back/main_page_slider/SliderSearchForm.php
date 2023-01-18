<?php

namespace App\Forms\back\main_page_slider;

use App\Forms\BaseForm;
use App\Models\FileModel;
use App\Models\ImageSliderModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class SliderSearchForm extends BaseForm
{
	public $related_item;

	protected $validationRules = [
        'related_item' => 'permit_empty|string|in_list[category, product]',
	];

    public function search()
    {
        $model = new ImageSliderModel();

		$images = $model;
		$images = $images
			->select(ImageSliderModel::table() . '.*')
            ->select('fileTable.url, fileTable.related_item, fileTable.item_id')
			->select('case related_item
						when "' . FileModel::RELATED_ITEM_CATEGORY . '"
							then (select title from ' . CategoryModel::table() . ' where category_id = fileTable.item_id)
						when "' . FileModel::RELATED_ITEM_PRODUCT . '"
							then (select title from ' . ProductModel::table() . ' where product_id = fileTable.item_id)
						else null
					end as title')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.file_id = ' . ImageSliderModel::table() . '.file_id');

        if (!empty($this->related_item)) {
			$images->where('fileTable.related_item', $this->related_item);
		}
		
		$images = $images->orderBy(ImageSliderModel::table() . '.image_slider_id', 'ASC')
			->withDeleted()
			->paginate(20, 'default');

		return [
			'searchResult' => $images,
			'pager' => $model->pager,
			'model' => $model,
			'form' => $this,
		];
    }
}