<?php

namespace App\Forms\back\main_page_slider;

use App\Forms\BaseForm;
use App\Models\CategoryModel;
use App\Models\FileModel;
use App\Models\ImageSliderModel;
use App\Models\ProductModel;
use CodeIgniter\Database\BaseBuilder;

class ImageSearchForm extends BaseForm
{
    public $file_id;
	public $related_item;

	protected $validationRules = [
		'file_id' => 'permit_empty|integer',
        'related_item' => 'permit_empty|string|in_list[category, product]',
	];

    public function search()
    {
        $model = new FileModel();

		$images = $model;
		$images = $images
			->select(FileModel::table() . '.*')
			->select('case related_item
						when "' . FileModel::RELATED_ITEM_CATEGORY . '"
							then (select title from ' . CategoryModel::table() . ' where category_id = ' . FileModel::table() . '.item_id)
						when "' . FileModel::RELATED_ITEM_PRODUCT . '"
							then (select title from ' . ProductModel::table() . ' where product_id = ' . FileModel::table() . '.item_id)
						else null
					end as title')
			->whereIn('related_item', [FileModel::RELATED_ITEM_CATEGORY, FileModel::RELATED_ITEM_PRODUCT])
			->whereNotIn('file_id', static fn (BaseBuilder $builder) => $builder
					->select('file_id')
					->from(ImageSliderModel::table())
					->where('type', ImageSliderModel::TYPE_MAIN_PAGE)
				);

        if (!empty($this->related_item)) {
			$images->where('related_item', $this->related_item);
		}

		$images = $images->orderBy(FileModel::table() . '.file_id', 'ASC')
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