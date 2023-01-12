<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductParameterModel extends Model
{
    const PAREMETER_WEIGHT = 1;
    const PAREMETER_VOLUME = 2;

    const MEASURE_GRAM = 1;
    const MEASURE_KILOGRAM = 2;
    const MEASURE_MILLILITER = 3;
    const MEASURE_LITER = 4;

    const MEASURE_GRAM_LABEL = 'грамм';
    const MEASURE_KILOGRAM_LABEL = 'килограмм';
    const MEASURE_MILLILITER_LABEL = 'миллилитр';
    const MEASURE_LITER_LABEL = 'литр';

    protected $DBGroup          = 'default';
    protected $table            = 'product_parameter';
    protected $primaryKey       = 'product_parameter_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'product_id',
        'parameter',
        'value',
        'measure_unit',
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
		return 'product_parameter';
	}

    public static function measureWeightList()
    {
        return [
            self::MEASURE_GRAM => self::MEASURE_GRAM_LABEL,
            self::MEASURE_KILOGRAM => self::MEASURE_KILOGRAM_LABEL,
        ];
    }

    public static function measureVolumeList()
    {
        return [
            self::MEASURE_MILLILITER => self::MEASURE_MILLILITER_LABEL,
            self::MEASURE_LITER => self::MEASURE_LITER_LABEL,
        ];
    }

    public static function getMeasureAbbr()
    {
        return [
            self::MEASURE_GRAM => 'г',
            self::MEASURE_KILOGRAM => 'кг',
            self::MEASURE_MILLILITER => 'мл',
            self::MEASURE_LITER => 'л',
        ];
    }
}
