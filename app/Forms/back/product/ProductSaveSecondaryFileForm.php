<?php

namespace App\Forms\back\product;

use App\Forms\BaseForm;
use App\Models\FileModel;
use App\Models\ProductModel;

class ProductSaveSecondaryFileForm extends BaseForm
{
    public $product_id;
    public $file_secondary;

    protected $validationRules = [
        'product_id' => 'required|integer',
        'file_secondary.*' => 'permit_empty|uploaded[file_secondary]|max_size[file_secondary,5000]|is_image[file_secondary]|ext_in[file_secondary,png,jpeg,jpg]|mime_in[file_secondary,image/png,image/jpg,image/jpeg]',
    ];

    protected $cleanValidationRules = false;

    public function save()
    {
        $productModel = new ProductModel();
        $product = $productModel->find($this->product_id);

        if (empty($product)) {
            $this->setError('', 'Товар не найден');
            return false;
        }

        $fileModel = new FileModel();
        $existproductImage = $fileModel
            ->where('item_id', $this->product_id)
            ->where('related_item', FileModel::RELATED_ITEM_PRODUCT)
            ->countAllResults();

        if (((int)$existproductImage + count($this->file_secondary)) > 10) {
            $this->setError('', 'Максимальное количество изображений товара - 10');
            return false;
        }

        foreach ($this->file_secondary as $file) {
            $fileDataDisk = FileModel::saveFileOnDisk($file, FileModel::TYPE_IMAGE);
            $fileData = [
                'type' => FileModel::TYPE_IMAGE,
                'related_item' => FileModel::RELATED_ITEM_PRODUCT,
                'item_id' => $this->product_id,
                'url' => $fileDataDisk['fileName'],
                'mime_type' => $fileDataDisk['mimeType'],
                'importance_type' => FileModel::IMPORTANCE_TYPE_SECONDARY,
                'original_name' => $fileDataDisk['originalName'],
            ];

            if (!$fileModel->save($fileData)) {
                $this->setError('', 'Не удалось сохранить изображение для товара');
                return false;
            }
        }

        return true;
    }
}