<?php

namespace App\Libraries\Widgets;

class Widget
{
	public static function listView(array $data): ListViewWidget
	{
		return new ListViewWidget($data);
	}

	public static function detailsView(array $data): DetailsViewWidget
	{
		return new DetailsViewWidget($data);
	}
}