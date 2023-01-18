<?php

namespace App\Controllers\back;

use App\Forms\back\product\SliderAddForm;
use App\Forms\back\main_page_slider\SliderSearchForm;
use App\Forms\back\main_page_slider\ImageSearchForm;
use App\Models\FileModel;
use App\Models\ImageSliderModel;
use CodeIgniter\API\ResponseTrait;

class MainPageSliderController extends BaseBackController
{
    use ResponseTrait;

    public function index()
    {
        $model = new SliderSearchForm();
        $model->fill($this->request->getGet());
        $searchResult = $model->search();

        $data = array_merge([
            'title' => 'Слайдер изображений основной страницы',
        ], $searchResult);

        return view('back/slider-main-page/index', array_merge($data, $this->requestData));
    }

    public function imageList()
    {
        $model = new ImageSearchForm();
        $model->fill($this->request->getGet());
        $searchResult = $model->search();

        $data = array_merge([
            'title' => 'Добавить изображения для слайдера главной страницы',
        ], $searchResult);

        return view('back/slider-main-page/image-list', array_merge($data, $this->requestData));
    }

    public function add($id)
    {
        $imageSliderModel = new ImageSliderModel();
        $imageCount = $imageSliderModel->getCountByType(ImageSliderModel::TYPE_MAIN_PAGE);

        if ($imageCount >= ImageSliderModel::MAIN_PAGE_MAX_IMAGE) {
            return redirect()->back()->with('redirectError', 'Загружено максимальное количество изображений для слайдера главной страницы - ' . ImageSliderModel::MAIN_PAGE_MAX_IMAGE);
        }

        $imageSliderData = [
            'file_id' => $id,
            'type' => ImageSliderModel::TYPE_MAIN_PAGE,
        ];

        if (!$imageSliderModel->save($imageSliderData)) {
            return redirect()->back()->with('redirectError', 'Не удалось добавить изображение для слайдера');
        }
        
        return redirect()->to('/admin/slider-main');
    }

    public function delete($id)
    {
        $imageSliderModel = new ImageSliderModel();
        $image = $imageSliderModel
            ->where('image_slider_id', $id)
            ->first();

        if (empty($image)) {
            return redirect()->back()->with('redirectError', 'Изображение слайдера с id ' . $id . ' не найдено');
        }

        if (!$imageSliderModel->delete($image->image_slider_id)) {
            return redirect()->back()->with('redirectError', 'Не удалось удалить изображение слайдера');
        }
            
        return redirect()->to('/admin/slider-main');
    }
}