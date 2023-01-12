<?php

namespace App\Forms\back\product;

use App\Forms\BaseForm;
use App\Models\FileModel;
use App\Models\ProductModel;

class ProductDeleteSecondaryFileForm extends BaseForm
{
    public $product_id;
    public $file_id;

    protected $validationRules = [
        'product_id' => 'required|integer',
        'file_id' => 'required|integer',
    ];

    protected $cleanValidationRules = false;

    public function delete()
    {
        $productModel = new ProductModel();
        $product = $productModel->find($this->product_id);

        if (empty($product)) {
            $this->setError('', 'Товар не найден');
            return false;
        }

        $fileModel = new FileModel();
        $file = $fileModel
            ->where('file_id', $this->file_id)
            ->where('item_id', $this->product_id)
            ->where('related_item', FileModel::RELATED_ITEM_PRODUCT)
            ->where('importance_type', FileModel::IMPORTANCE_TYPE_SECONDARY)
            ->first();

        if (empty($file)) {
            $this->setError('', 'Файл не найден');
            return false;
        }

        if (!$fileModel->delete($file->file_id)) {
            $this->setError('', 'Не удалось удалить файл');
            return false;
        }

        return true;
    }
}