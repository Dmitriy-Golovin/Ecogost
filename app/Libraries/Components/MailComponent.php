<?php

namespace App\Libraries\Components;

class MailComponent
{
	public static function sendBulkPurchase($data) {
		$email = \Config\Services::email();
		
		$email->setFrom(getenv('host.email'), 'EcoSbor');
		$email->setTo(getenv('admin.email'));

		$message = '<html>
					  <head>
					  </head>
					  <body>
					    <h2>Оптовая заявка</h2>
						<p>Имя: ' . $data['name'] . '</p>
                        <p>Телефон: ' . $data['phone'] . '</p>
                        <p>Город: ' . $data['city'] . '</p>
					  </body>
					</html>';
		$email->setSubject($data['name'] . ' оптовая заявка');
		$email->setMessage($message);

		return $email->send();
	}
}