<?php

namespace App\Controllers\front;

class PaymentDeliveryInfoController extends BaseFrontController
{
    public function index()
    {
		$data = [
			'title' => 'Условия заказа. Оплата и доставка',
		];
		
        return view('front/payment_and_delivery/index', array_merge($data, $this->requestData));
    }
}