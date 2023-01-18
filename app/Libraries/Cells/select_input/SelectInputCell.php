<?php

namespace App\Libraries\Cells\select_input;

class SelectInputCell
{
	public function renderBase(array $params)
	{
		return view('App\Libraries\Cells\select_input\Views\select_base', $params);
	}

	public function renderFilter(array $params)
	{
		return view('App\Libraries\Cells\select_input\Views\select_filter', $params);
	}

	public function renderFilterString(array $params)
	{
		return view('App\Libraries\Cells\select_input\Views\select_filter_string', $params);
	}
}