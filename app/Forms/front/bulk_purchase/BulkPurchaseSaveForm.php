<?php

namespace App\Forms\front\bulk_purchase;

use App\Forms\BaseForm;
use App\Libraries\Components\MailComponent;

class BulkPurchaseSaveForm extends BaseForm
{
    public $name;
    public $phone;
    public $city;

    protected $validationRules = [
        'name' => 'required|string',
        'phone' => 'required|string|regex_match[/^\+[0-9]{1} [0-9]{3}-[0-9]{3}-[0-9]{4}$/]',
        'city' => 'required|string',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Имя - поле обязательно для заполнения',
        ],
        'phone' => [
            'required' => 'Телефон - поле обязательно для заполнения',
            'regex_match' => 'Телефон должен быть в формате: +8 888-888-8888',
        ],
        'city' => [
            'required' => 'Город - поле обязательно для заполнения',
        ],
    ];

    protected $cleanValidationRules = false;

    public function save()
    {
        $data = [
            'name' => $this->name,
            'phone' => $this->phone,
            'city' => $this->city,
        ];

        if (!MailComponent::sendBulkPurchase($data)) {
			$this->setError('', 'Не удалось отправить email');
			// return false;
		}

		return true;
    }
}