<?php

namespace App\Libraries\Cells\textarea_input;

class TextareaInputCell
{
	public function renderBase(array $params)
	{
		return view('App\Libraries\Cells\textarea_input\Views\textarea_base', $params);
	}
}