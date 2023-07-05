<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    const STATUS_ACTIVE = 1;
    const STATUS_DISABLED = 2;

    const STATUS_ACTIVE_LABEL = 'активный';
    const STATUS_DISABLED_LABEL = 'скрытый';

    const MAX_IMAGE_FILE = 10;

    protected $DBGroup          = 'default';
    protected $table            = 'product';
    protected $primaryKey       = 'product_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'category_id',
        'title',
        'description',
        'status',
        'price',
        'stock',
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
		return 'product';
	}

    public static function getStatusLabels()
    {
        return [
            self::STATUS_ACTIVE => self::STATUS_ACTIVE_LABEL,
            self::STATUS_DISABLED => self::STATUS_DISABLED_LABEL,
        ];
    }

    public static function getLabels()
    {
        return [
            'product_id' => 'ID',
            'category' => 'Категория',
            'category_id' => 'Категория',
            'title' => 'Название',
            'description' => 'Описание',
            'file' => 'Основное изображение',
            'file_secondary' => 'Изображения',
            'status' => 'Статус',
            'price' => 'Цена',
            'stock' => 'Количество на складе',
            'weight' => 'Вес',
            'volume' => 'Объем',
            'measure_unit' => 'Единицы измерения',
            'weight_measure' => 'Единицы измерения веса',
            'volume_measure' => 'Единицы измерения объема',
            'created_at' => 'Дата создания',
        ];
    }

    public function getProductData(int $productId)
    {
        $product = $this
            ->select(ProductModel::table() . '.*')
            ->select('categoryTable.title as category')
            ->select('fileTable.url as fileUrl, fileTable.file_id, fileTable.type as fileType')
			->join(CategoryModel::table() . ' as categoryTable',
				'categoryTable.category_id = ' . ProductModel::table() . '.category_id')
            ->join(FileModel::table() . ' as fileTable', 'fileTable.item_id = ' . ProductModel::table() . '.product_id
                and fileTable.related_item = "' . FileModel::RELATED_ITEM_PRODUCT . '"
                and fileTable.importance_type = ' . FileModel::IMPORTANCE_TYPE_MAIN, 'left')
            ->where(ProductModel::table() . '.product_id', $productId)
            ->first();

        $productParameterModel = new ProductParameterModel();
        $parameterQuery = $productParameterModel
            ->where('product_id', $product->product_id)
            ->get();

        foreach ($parameterQuery->getResultObject() as $item) {
            if ((int)$item->parameter === ProductParameterModel::PAREMETER_WEIGHT) {
                $product->weight = $item->value;
                $product->weight_measure = $item->measure_unit;
            }

            if ((int)$item->parameter === ProductParameterModel::PAREMETER_VOLUME) {
                $product->volume = $item->value;
                $product->volume_measure = $item->measure_unit;
            }
        }

        $product->price = rtrim(rtrim(number_format($product->price, 2, ',', ''), '\0'), '\,');

        return $product;
    }

    public function getProductParameterList($product)
    {
        $productParameterModel = model('App\Models\ProductParameterModel');
        $parameterQuery = $productParameterModel
            ->where('product_id', $product->product_id)
            ->get();

        foreach ($parameterQuery->getResultObject() as $item) {
            if ((int)$item->parameter === ProductParameterModel::PAREMETER_WEIGHT) {
                $product->weight = $item->value;
                $product->weight_measure = $item->measure_unit;
            }

            if ((int)$item->parameter === ProductParameterModel::PAREMETER_VOLUME) {
                $product->volume = $item->value;
                $product->volume_measure = $item->measure_unit;
            }
        }

        return $product;
    }

    public function getSecondaryFileList(int $id)
    {
        $result = [];
        $fileModel = new FileModel();
        $query = $fileModel
            ->select('file_id, url as fileUrl, type as fileType')
            ->where('item_id', $id)
            ->where('related_item', FileModel::RELATED_ITEM_PRODUCT)
            ->where('importance_type', FileModel::IMPORTANCE_TYPE_SECONDARY)
            ->get();

        foreach ($query->getResultObject() as $item) {
            $item->fileUrl = FileModel::preparePathToOpenFile($item->fileUrl, $item->fileType);
            $result[] = $item;
        }

        return $result;
    }

    protected function deleteFilesOfEntity(array $data)
	{
        $fileModel = new FileModel();
        $deleteQuery = $fileModel
            ->where('item_id', $data['id'])
            ->where('related_item', FileModel::RELATED_ITEM_PRODUCT)
            ->get();

		foreach ($deleteQuery->getResultObject() as $file) {
            $fileModel->delete($file->file_id);
		}
	}
}
