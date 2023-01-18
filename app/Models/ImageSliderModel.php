<?php

namespace App\Models;

use CodeIgniter\Model;

class ImageSliderModel extends Model
{
    const TYPE_MAIN_PAGE = 1;

    const ENTITY_CATEGORY = 'category';
    const ENTITY_PRODUCT = 'product';

    const ENTITY_CATEGORY_LABEL = 'категория';
    const ENTITY_PRODUCT_LABEL = 'товар';

    const MAIN_PAGE_MAX_IMAGE = 10;

    protected $DBGroup          = 'default';
    protected $table            = 'image_slider';
    protected $primaryKey       = 'image_slider_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'file_id',
        'type',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'int';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public static function table()
	{
        return 'image_slider';
	}

    public static function getLabels()
    {
        return [
            'image_slider_id' => 'ID',
            'related_item' => 'Сущность',
            'title' => 'Название',
            'file_id' => 'Изображение',
            'created_at' => 'Дата создания',
        ];
    }

    public static function getEntityListlabels()
    {
        return [
            self::ENTITY_CATEGORY => self::ENTITY_CATEGORY_LABEL,
            self::ENTITY_PRODUCT => self::ENTITY_PRODUCT_LABEL,
        ];
    }

    public static function getPrimaryKeyFieldByEntity()
    {
        return [
            self::ENTITY_CATEGORY => 'category_id',
            self::ENTITY_PRODUCT => 'product_id',
        ];
    }

    public function getCountByType($type)
    {
        $count = $this
            ->where('type', $type)
            ->countAllResults();

        return $count;
    }

    public function getImageByType($type)
    {
        $query = $this
            ->select(self::table() . '.*')
            ->select('fileTable.url, fileTable.related_item, fileTable.item_id, fileTable.type as fileType')
            ->select('case fileTable.related_item
						when "' . FileModel::RELATED_ITEM_CATEGORY . '"
							then (select title from ' . CategoryModel::table() . ' where category_id = fileTable.item_id)
						when "' . FileModel::RELATED_ITEM_PRODUCT . '"
							then (select title from ' . ProductModel::table() . ' where product_id = fileTable.item_id)
						else null
					end as title')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.file_id = ' . self::table() . '.file_id')
            ->where(self::table() . '.type', $type)
            ->findAll();

        return $query;
    }
}
