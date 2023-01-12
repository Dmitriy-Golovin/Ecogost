<?php

namespace App\Libraries\Cells\ckeditor;

class CKEditorCell
{
	public function renderBase(array $params)
	{
		return view('App\Libraries\Cells\ckeditor\Views\ckeditor_base', $params);
	}
}