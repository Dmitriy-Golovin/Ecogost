<?php

namespace App\Libraries\Cells\upload_file_input;

class UploadFileInputCell
{
	public function renderBase(array $params)
	{
		return view('App\Libraries\Cells\upload_file_input\Views\upload_file_base', $params);
	}

	public function renderImage(array $params)
	{
		return view('App\Libraries\Cells\upload_file_input\Views\upload_file_image', $params);
	}
}