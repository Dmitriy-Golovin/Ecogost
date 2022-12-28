<?php

namespace App\Libraries\Cells\text_input;

class TextInputCell
{
	public function renderBase(array $params)
	{
		return view('App\Libraries\Cells\text_input\Views\text_base', $params);
	}

	public function renderFilter(array $params)
	{
		return view('App\Libraries\Cells\text_input\Views\text_filter', $params);
	}
}