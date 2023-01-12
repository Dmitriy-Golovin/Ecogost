<?php

namespace App\Forms\back\product;

use App\Forms\BaseForm;
use App\Models\CategoryModel;
use App\Models\FileModel;
use App\Models\ProductModel;
use App\Models\ProductParameterModel;

class ProductSaveForm extends BaseForm
{
    const SCENARIO_CREATE = 'create';
    const SCENARIO_EDIT = 'edit';

    public $labels;

    public $product_id;
    public $category_id;
    public $title;
    public $description;
    public $file;
    public $delete_file;
    public $fileUrl;
    public $file_id;
    public $price;
    public $stock;
    public $weight;
    public $weight_measure;
    public $volume;
    public $volume_measure;

    protected $validationRules = [
        'product_id' => 'permit_empty|integer',
        'category_id' => 'required|integer',
        'title' => 'required|string',
        'description' => 'required|string',
        'file' => 'permit_empty|uploaded[file]|max_size[file,5000]|is_image[file]|ext_in[file,png,jpeg,jpg]|mime_in[file,image/png,image/jpg,image/jpeg]',
        'delete_file' => 'required|integer|in_list[0,1]',
        'price' => 'required|numeric|regex_match[/^((\d{1,6})|(\d{1,6}\.[0-9]{1,2}))$/]',
        'stock' => 'required|integer',
        'weight' => 'permit_empty|required_without[volume]|numeric|regex_match[/^((\d{1,6})|(\d{1,6}\.[0-9]{1,2}))$/]',
        'weight_measure' => 'permit_empty|required_without[volume]|integer|in_list[1,2]',
        'volume' => 'permit_empty|required_without[weight]|numeric|regex_match[/^((\d{1,6})|(\d{1,6}\.[0-9]{1,2}))$/]',
        'volume_measure' => 'permit_empty|required_without[weight]|integer|in_list[3,4]',
    ];

    protected $cleanValidationRules = false;

	public function __construct()
	{
		parent::__construct();
		$this->labels = ProductModel::getLabels();
	}

    public function save()
    {
        $productData = [
            'title' => $this->title,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'price' => $this->price,
            'stock' => $this->stock,
        ];
        $categoryModel = new CategoryModel();
        $category = $categoryModel
            ->where('category_id', $this->category_id)
            ->first();

        if (empty($category)) {
            $this->setError('', 'Неверный параметр category_id');
            return false;
        }

        $productModel = new ProductModel();

        if ($this->scenario === self::SCENARIO_CREATE) {
            $productData['status'] = ProductModel::STATUS_ACTIVE;
        }

        if ($this->scenario === self::SCENARIO_EDIT) {
            if (empty($this->product_id)) {
                $this->setError('', 'Отсутствует параметр product_id');
                return false;
            }

            $productData['product_id'] = $this->product_id;
        }

        $productModel->db->transBegin();

        if (!$productModel->save($productData)) {
            $this->setError('', 'Не удалось сохранить товар');
            $productModel->db->transRollback();
            return false;
        }

        $this->product_id = (is_null($this->product_id))
            ? $productModel->insertID
            : $this->product_id;

        $productParameterModel = new ProductParameterModel();
        $fileModel = new FileModel();

        if ($this->scenario === self::SCENARIO_CREATE && empty($this->file)) {
            $this->setError('', 'Загрузите основное изображение для товара');
            $productModel->db->transRollback();
            return false;
        }

        if ($this->scenario === self::SCENARIO_EDIT && empty($this->file) && (int)$this->delete_file === 1) {
            $this->setError('', 'Загрузите основное изображение для товара');
            $productModel->db->transRollback();
            return false;
        }

        if ((int)$this->delete_file === 1 && $this->scenario === self::SCENARIO_EDIT) {
            $file = $fileModel
                ->where('item_id', $this->product_id)
                ->where('related_item', FileModel::RELATED_ITEM_PRODUCT)
                ->where('importance_type', FileModel::IMPORTANCE_TYPE_MAIN)
                ->first();

            $fileModel->delete($file->file_id);
        }

        if (!empty($this->file)) {
            $fileDataDisk = FileModel::saveFileOnDisk($this->file, FileModel::TYPE_IMAGE);
            $fileData = [
                'type' => FileModel::TYPE_IMAGE,
                'related_item' => FileModel::RELATED_ITEM_PRODUCT,
                'item_id' => $this->product_id,
                'url' => $fileDataDisk['fileName'],
                'mime_type' => $fileDataDisk['mimeType'],
                'importance_type' => FileModel::IMPORTANCE_TYPE_MAIN,
                'original_name' => $fileDataDisk['originalName'],
            ];

            if (!$fileModel->save($fileData)) {
                $this->setError('', 'Не удалось сохранить основное изображение для товара');
                $productModel->db->transRollback();
                return false;
            }
        }

        $existWeightParameter = $productParameterModel
            ->where('product_id', $this->product_id)
            ->where('parameter', ProductParameterModel::PAREMETER_WEIGHT)
            ->first();

        $existVolumeParameter = $productParameterModel
            ->where('product_id', $this->product_id)
            ->where('parameter', ProductParameterModel::PAREMETER_VOLUME)
            ->first();

        if (!empty($this->weight)) {
            $weightParameter = [
                'parameter' => ProductParameterModel::PAREMETER_WEIGHT,
                'value' => $this->weight,
                'measure_unit' => $this->weight_measure,
                'product_id' => $this->product_id,
            ];

            if ($this->scenario === self::SCENARIO_EDIT && !empty($existWeightParameter)) {
                $weightParameter['product_parameter_id'] = $existWeightParameter->product_parameter_id;
            }

            if (!$productParameterModel->save($weightParameter)) {
                $this->setError('', 'Не удалось сохранить вес товара');
                $productModel->db->transRollback();
                return false;
            }
        }

        if (empty($this->weight) && $this->scenario === self::SCENARIO_EDIT && !empty($existWeightParameter)) {
            $productParameterModel->delete($existWeightParameter->product_parameter_id);
        }

        if (!empty($this->volume)) {
            $volumeParameter = [
                'parameter' => ProductParameterModel::PAREMETER_VOLUME,
                'value' => $this->volume,
                'measure_unit' => $this->volume_measure,
                'product_id' => $this->product_id,
            ];

            if ($this->scenario === self::SCENARIO_EDIT && !empty($existVolumeParameter)) {
                $volumeParameter['product_parameter_id'] = $existVolumeParameter->product_parameter_id;
            }

            if (!$productParameterModel->save($volumeParameter)) {
                $this->setError('', 'Не удалось сохранить объем товара');
                $productModel->db->transRollback();
                return false;
            }
        }

        if (empty($this->volume) && $this->scenario === self::SCENARIO_EDIT && !empty($existVolumeParameter)) {
            $productParameterModel->delete($existVolumeParameter->product_parameter_id);
        }

        $productModel->db->transCommit();
        return true;
    }
}