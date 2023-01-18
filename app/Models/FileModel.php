<?php

namespace App\Models;

use CodeIgniter\Model;

class FileModel extends Model
{
    const TYPE_IMAGE = 1;

	const TYPE_IMAGE_URL_LABEL = 'img';
	
	const IMPORTANCE_TYPE_MAIN = 1;
	const IMPORTANCE_TYPE_SECONDARY = 2;

	const RELATED_ITEM_USER = 'user';
	const RELATED_ITEM_CATEGORY = 'category';
	const RELATED_ITEM_PRODUCT = 'product';

	const RELATED_ITEM_USER_LABEL = 'пользователь';
	const RELATED_ITEM_CATEGORY_LABEL = 'категория';
	const RELATED_ITEM_PRODUCT_LABEL = 'товар';

	const MIME_JPEG = 'image/jpeg';
	const MIME_PNG = 'image/png';

    protected $DBGroup          = 'default';
    protected $table            = 'file';
    protected $primaryKey       = 'file_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'type',
        'item_id',
        'related_item',
        'importance_type',
        'url',
        'mime_type',
        'original_name',
        '',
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
    protected $beforeDelete   = ['deleteFileFromDisk'];
    protected $afterDelete    = [];

    public static function table()
	{
		return 'file';
	}

	public static function getLabels()
    {
        return [
            'file_id' => 'ID',
            'related_item' => 'Сущность',
            'title' => 'Название',
            'file' => 'Изображение',
            'created_at' => 'Дата создания',
        ];
    }

    public static function typeLabel() {
		return [
			self::TYPE_IMAGE => self::TYPE_IMAGE_URL_LABEL,
		];
	}

	public static function getRalatedItemLabels()
	{
		return [
			self::RELATED_ITEM_USER => self::RELATED_ITEM_USER_LABEL,
			self::RELATED_ITEM_CATEGORY => self::RELATED_ITEM_CATEGORY_LABEL,
			self::RELATED_ITEM_PRODUCT => self::RELATED_ITEM_PRODUCT_LABEL,
		];
	}

    public static function getUploadFileDir($fileType) {
		$dir = WRITEPATH;

		if ($fileType == self::TYPE_IMAGE) {
			$dir = $dir . 'uploads/image';
		}

		if (!is_dir($dir)) {
			return $dir;
		}

		return $dir;
	}

    public static function compressImage($imagePath, $mimeType)
	{
		if ($mimeType === self::MIME_JPEG) {
			// $im = new \Imagick($imagePath);
			// $im->setImageCompressionQuality(50);
			// $im->writeImage($imagePath);
			$im = imagecreatefromjpeg($imagePath);
			imagejpeg($im, $imagePath, 50);
		} else if ($mimeType === self::MIME_PNG) {
			$im = imagecreatefrompng($imagePath);
			imagepng($im, $imagePath, 5);
		}
	}

    public static function prepareImageData($imagePath, $mimeType, $fileSize) {
		if ((int)$fileSize > 350000) {
			self::compressImage($imagePath, $mimeType);
		}

		$image = \Config\Services::image()->withFile($imagePath);
		$scaleWidth = ($image->getWidth() > 300) ? (300 / $image->getWidth()) : 1;
     	$scaleHeight = ($image->getHeight() > 300) ? (300 / $image->getHeight()) : 1;
     	$scale = min($scaleWidth, $scaleHeight);

     	$previewWidth = round($image->getWidth() * $scale);
     	$previewHeight = round($image->getHeight() * $scale);

     	return [
     		'previewHeight' => $previewHeight,
     		'previewWidth' => $previewWidth,
     ];
	}

	public static function saveFileOnDisk($file, $fileType) {
		$imageData = null;
		$fileSize = $file->getSize();
		$userDir = self::getUploadFileDir($fileType);
		$originalFileName = $file->getName();
		$originalImgName = str_replace(" ", "_", $file->getName());
		$imgRandomName = $file->getRandomName();
		$mimeType = $file->getMimeType();
		$imgRandomNameWithoutExec = substr($imgRandomName, 0, strrpos($imgRandomName, '.'));
		$fileName = $imgRandomNameWithoutExec . '_' . $originalImgName;
		$file->move($userDir, $fileName);

		// if ($fileType == FileModel::TYPE_IMAGE) {
		// 	$imageData = self::prepareImageData(self::getUploadFileDir($fileType) . '/' . $fileName, $mimeType, $fileSize);
		// }

    return ['fileName' => $fileName, 'mimeType' => $mimeType, 'originalName' => $originalFileName/* , 'imageData' => $imageData */];
	}

    public static function preparePathToOpenFile($path, $type) {
		return '/openFile/' . FileModel::typeLabel()[$type] . '/' . $path;
	}

    protected function deleteFileFromDisk(array $data)
	{
		$fileList = $this->find($data['id']);

		foreach ($fileList as $file) {
			unlink(self::getUploadFileDir($file->type) . '/' . $file->url);
		}
	}
}