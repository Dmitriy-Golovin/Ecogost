<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    const TYPE_PARENT_CATEGORY = 1;
    const TYPE_SUB_CATEGORY = 2;

    const TYPE_PARENT_CATEGORY_LABEL = 'Основная категория';
    const TYPE_SUB_CATEGORY_LABEL = 'Подкатегория';

    const STATUS_ACTIVE = 1;
    const STATUS_DISABLED = 2;

    const STATUS_ACTIVE_LABEL = 'активная';
    const STATUS_DISABLED_LABEL = 'скрытая';

    protected $DBGroup          = 'default';
    protected $table            = 'category';
    protected $primaryKey       = 'category_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'parent_id',
        'title',
        'description',
        'status',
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
    protected $afterDelete    = ['deleteFilesOfEntity'];

    public static function table()
	{
		return 'category';
	}

    public static function getLabels()
    {
        return [
            'category_id' => 'ID',
            'title' => 'Название',
            'description' => 'Описание',
            'file' => 'Изображение',
            'type' => 'Тип',
            'status' => 'Статус',
            'parent' => 'Родительская категория',
            'parent_id' => 'Родительская категория',
            'created_at' => 'Дата создания',
        ];
    }

    public static function getTypeLabels()
    {
        return [
            self::TYPE_PARENT_CATEGORY => self::TYPE_PARENT_CATEGORY_LABEL,
            self::TYPE_SUB_CATEGORY => self::TYPE_SUB_CATEGORY_LABEL,
        ];
    }

    public static function getStatusLabels()
    {
        return [
            self::STATUS_ACTIVE => self::STATUS_ACTIVE_LABEL,
            self::STATUS_DISABLED => self::STATUS_DISABLED_LABEL,
        ];
    }

    public function getCategoryList()
    {
        $result = [];

        $query = $this
            ->get();

        foreach ($query->getResultObject() as $item) {
            $result[] = (array)$item;
        }

        return $result;
    }

    public static function getCategoryListData()
    {
        $model = model('App\Models\CategoryModel');
        $result = [];
        $query = $model
            ->select($model::table() . '.*')
            ->select('fileTable.file_id, fileTable.url, fileTable.type as fileType')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.item_id = ' . $model::table() . '.category_id
                and fileTable.related_item = "' . FileModel::RELATED_ITEM_CATEGORY . '"
                and fileTable.importance_type = ' . FileModel::IMPORTANCE_TYPE_MAIN)
            ->where($model::table() . '.status', self::STATUS_ACTIVE)
            ->get();

        foreach ($query->getResultObject() as $item) {
            $item->url = FileModel::preparePathToOpenFile($item->url, $item->fileType);
            $result[] = $item;
        }

        return $result;
    }

    public function getParentCategoryList(int $exceptionId = null): array
    {
        $result = [];

        $query = $this
            ->where('parent_id', null);

        if (!empty($exceptionId)) {
            $query->where('category_id !=', $exceptionId);
        }
            
        $query = $query->get();

        foreach ($query->getResultObject() as $item) {
            $result[] = (array)$item;
        }

        return $result;
    }

    public function getSubCategoryList()
    {
        $result = [];

        $query = $this
            ->where('parent_id is not null')
            ->get();

        foreach ($query->getResultObject() as $item) {
            $result[] = (array)$item;
        }

        return $result;
    }

    public function getCategoryData($categoryId)
    {
        $category = $this
            ->select(CategoryModel::table() . '.*')
            ->select('categoryParent.title as parent')
            ->select('if(' . CategoryModel::table() . '.parent_id is null,
				' . CategoryModel::TYPE_PARENT_CATEGORY . ',
				' . CategoryModel::TYPE_SUB_CATEGORY . ') as type')
            ->select('fileTable.url as fileUrl, fileTable.file_id, fileTable.type as fileType')
			->join(CategoryModel::table() . ' as categoryParent',
				'categoryParent.category_id = ' . CategoryModel::table() . '.parent_id', 'left')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.item_id = ' . CategoryModel::table() . '.category_id
                and fileTable.related_item = "' . FileModel::RELATED_ITEM_CATEGORY . '"
                and fileTable.importance_type = ' . FileModel::IMPORTANCE_TYPE_MAIN, 'left')
            ->where(CategoryModel::table() . '.category_id', $categoryId)
            ->first();

        return $category;
    }

    public function getProductList($categoryId)
    {
        $productModel = model('App\Models\ProductModel');
        $result = [];
        $query = $productModel
            ->select($productModel::table() . '.*')
            ->select('fileTable.file_id, fileTable.url, fileTable.type as fileType')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.item_id = ' . $productModel::table() . '.product_id
                and fileTable.related_item = "' . FileModel::RELATED_ITEM_PRODUCT . '" 
                and fileTable.importance_type = ' . FileModel::IMPORTANCE_TYPE_MAIN)
            ->where($productModel::table() . '.category_id', $categoryId)
            ->where($productModel::table() . '.status', $productModel::STATUS_ACTIVE)
            ->get();

        foreach ($query->getResultObject() as $item) {
            $item = $productModel->getProductParameterList($item);
            $item->url = FileModel::preparePathToOpenFile($item->url, $item->fileType);
            $item->price = rtrim(rtrim(number_format($item->price, 2, ',', ''), '\0'), '\,');
            $result[] = $item;
        }

        return $result;
    }

    protected function deleteFilesOfEntity(array $data)
	{
        $fileModel = new FileModel();
        $deleteQuery = $fileModel
            ->where('item_id', $data['id'])
            ->where('related_item', FileModel::RELATED_ITEM_CATEGORY)
            ->get();

		foreach ($deleteQuery->getResultObject() as $file) {
            $fileModel->delete($file->file_id);
		}
	}
}
