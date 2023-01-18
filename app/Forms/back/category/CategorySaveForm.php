<?php

namespace App\Forms\back\category;

use App\Forms\BaseForm;
use App\Models\CategoryModel;
use App\Models\FileModel;

class CategorySaveForm extends BaseForm
{
    const SCENARIO_CREATE = 'create';
    const SCENARIO_EDIT = 'edit';

    public $labels;

    public $category_id;
    public $title;
    public $description;
    // public $parent_id;
    public $file;
    public $delete_file;
    public $fileUrl;
    public $file_id;

    protected $validationRules = [
        'category_id' => 'permit_empty|integer',
        'title' => 'required|string',
        'description' => 'required|string',
        // 'parent_id' => 'permit_empty|integer',
        'file' => 'permit_empty|uploaded[file]|max_size[file,5000]|is_image[file]|ext_in[file,png,jpeg,jpg]|mime_in[file,image/png,image/jpg,image/jpeg]',
        'delete_file' => 'required|integer|in_list[0,1]',
    ];

    protected $cleanValidationRules = false;

	public function __construct()
	{
		parent::__construct();
		$this->labels = CategoryModel::getLabels();
	}

    public function save()
    {
        $categoryData = [
            'title' => $this->title,
            'description' => $this->description,
        ];
        $categoryModel = new CategoryModel();

        if ($this->scenario === self::SCENARIO_CREATE) {
            $categoryData['status'] = CategoryModel::STATUS_ACTIVE;
        }

        if ($this->scenario === self::SCENARIO_EDIT) {
            if (empty($this->category_id)) {
                $this->setError('', 'Отсутствует параметр category_id');
                return false;
            }

            $categoryData['category_id'] = $this->category_id;
        }

        // if (!empty($this->parent_id)) {
        //     $parentCategory = $categoryModel
        //         ->where('category_id', $this->parent_id)
        //         ->where('parent_id', null)
        //         ->first();

        //     if (empty($parentCategory)) {
        //         $this->setError('', 'Неверный параметр parent_id');
        //         return false;
        //     }

        //     $categoryData['parent_id'] = $this->parent_id;
        // }

        $categoryModel->db->transBegin();

        if (!$categoryModel->save($categoryData)) {
            $this->setError('', 'Не удалось сохранить категорию');
            $categoryModel->db->transRollback();
            return false;
        }

        $this->category_id = (is_null($this->category_id))
            ? $categoryModel->insertID
            : $this->category_id;

        $fileModel = new FileModel();

        if ($this->scenario === self::SCENARIO_CREATE && empty($this->file)) {
            $this->setError('', 'Загрузите изображение для категории');
            $categoryModel->db->transRollback();
            return false;
        }

        if ($this->scenario === self::SCENARIO_EDIT && empty($this->file) && (int)$this->delete_file === 1) {
            $this->setError('', 'Загрузите изображение для категории');
            $categoryModel->db->transRollback();
            return false;
        }

        if ((int)$this->delete_file === 1 && $this->scenario === self::SCENARIO_EDIT) {
            $file = $fileModel
                ->where('item_id', $this->category_id)
                ->where('related_item', FileModel::RELATED_ITEM_CATEGORY)
                ->where('importance_type', FileModel::IMPORTANCE_TYPE_MAIN)
                ->first();

            $fileModel->delete($file->file_id);
        }

        if (!empty($this->file)) {
            $fileDataDisk = FileModel::saveFileOnDisk($this->file, FileModel::TYPE_IMAGE);
            $fileData = [
                'type' => FileModel::TYPE_IMAGE,
                'related_item' => FileModel::RELATED_ITEM_CATEGORY,
                'item_id' => $this->category_id,
                'url' => $fileDataDisk['fileName'],
                'mime_type' => $fileDataDisk['mimeType'],
                'importance_type' => FileModel::IMPORTANCE_TYPE_MAIN,
                'original_name' => $fileDataDisk['originalName'],
            ];

            if (!$fileModel->save($fileData)) {
                $this->setError('', 'не удалось сохранить изображение для категории');
                $categoryModel->db->transRollback();
                return false;
            }
        }

        $categoryModel->db->transCommit();
        return true;
    }
}