<?php

namespace App\Libraries\Cells\range_input;

class RangeInputCell
{
	public function renderNumeric(array $params)
	{
		return view('App\Libraries\Cells\range_input\Views\range_numeric', $params);
	}
}