<?php

namespace App\Libraries\Cells\file;

class ImageFileCell
{
	public function renderTemplateForLoad(array $params = [])
	{
		return view('App\Libraries\Cells\file\Views\image\image_file_template_load', $params);
	}

	public function renderAdminPreview(array $params = [])
	{
		return view('App\Libraries\Cells\file\Views\image\image_file_admin_preview', $params);
	}

	public function renderFileListUpload(array $params = [])
	{
		return view('App\Libraries\Cells\file\Views\image\file_list_upload', $params);
	}
}