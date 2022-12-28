<?php

namespace App\Libraries\Cells\bread_crumbs;

class BreadCrumbsCell
{
	public function renderBase(array $params)
	{
		return view('App\Libraries\Cells\bread_crumbs\Views\base', $params);
	}
}