<?php

namespace App\Libraries\Cells\number_input;

class NumberInputCell
{
	public function renderBase(array $params)
	{
		return view('App\Libraries\Cells\number_input\Views\number_base', $params);
	}
}