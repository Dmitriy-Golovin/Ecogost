<?php

namespace App\Controllers\front;

use App\Forms\front\bulk_purchase\BulkPurchaseSaveForm;

class BulkPurchaseController extends BaseFrontController
{
    public function index()
    {
        $session = \Config\Services::session();
        $model = new BulkPurchaseSaveForm();
		$data = [
			'title' => 'Оптовые закупки',
		];

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $model->fill($this->paramsData);

            if ($model->validate() && $model->save()) {
                $session->setFlashdata('flashSuccess', 'Вы успешно отправили заявку');
            } else {
                $session->setFlashdata('redirectError', $model->getFirstError());
            }
        }
		
        return view('front/bulk-purchase/index', array_merge($data, $this->requestData));
    }
}