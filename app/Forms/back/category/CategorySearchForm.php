<?php

namespace App\Forms\back\category;

use App\Forms\BaseForm;
use App\Models\CategoryModel;
use App\Models\FileModel;
use App\Libraries\DateAndTime\DateAndTime;

class CategorySearchForm extends BaseForm
{
	public $title;
	public $type;
	public $status;

	protected $validationRules = [
		'title' => 'permit_empty|string',
		'type' => 'permit_empty|integer|in_list[1,2]',
		'status' => 'permit_empty|integer|in_list[1,2]',
	];

	public function search()
	{;
		$model = new CategoryModel();

		$categories = $model;
		$categories = $categories
			->select(CategoryModel::table() . '.*')
			->select('categoryParent.title as parent')
			->select('if(' . CategoryModel::table() . '.parent_id is null,
				' . CategoryModel::TYPE_PARENT_CATEGORY . ',
				' . CategoryModel::TYPE_SUB_CATEGORY . ') as type')
            ->select('fileTable.url')
			->join(CategoryModel::table() . ' as categoryParent',
				'categoryParent.category_id = ' . CategoryModel::table() . '.parent_id', 'left')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.item_id = ' . CategoryModel::table() . '.category_id
                and fileTable.related_item = "' . FileModel::RELATED_ITEM_CATEGORY . '"
                and fileTable.importance_type = ' . FileModel::IMPORTANCE_TYPE_MAIN, 'left');

		if (!empty($this->title)) {
			$categories->like(CategoryModel::table() . '.title', $this->title);
		}

		if (!empty($this->type)) {
			if ((int)$this->type === CategoryModel::TYPE_PARENT_CATEGORY) {
                $categories->where(CategoryModel::table() . '.parent_id', null);
            }

            if ((int)$this->type === CategoryModel::TYPE_SUB_CATEGORY) {
                $categories->where(CategoryModel::table() . '.parent_id is not null');
            }
		}

		if (!empty($this->status)) {
			$categories->where(CategoryModel::table() . '.status', $this->status);
		}
		
		$categories = $categories->orderBy('category_id', 'ASC')
			->withDeleted()
			->paginate(20, 'default');

		return [
			'searchResult' => $categories,
			'pager' => $model->pager,
			'model' => $model,
			'form' => $this,
		];
	}
}