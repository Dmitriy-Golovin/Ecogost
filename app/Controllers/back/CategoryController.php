<?php

namespace App\Controllers\back;

use App\Forms\back\category\CategorySaveForm;
use App\Forms\back\category\CategorySearchForm;
use App\Models\CategoryModel;

class CategoryController extends BaseBackController
{
    public function index()
    {
        $model = new CategorySearchForm();
        $model->fill($this->request->getGet());
        $searchResult = $model->search();

        $data = array_merge([
            'title' => 'Категории',
        ], $searchResult);

        return view('back/category/index', array_merge($data, $this->requestData));
    }

    public function details($id)
    {
        $model = new CategoryModel();
        $category = $model->getCategoryData($id);

        if (empty($category)) {
            return view('App\Views\back\templates\not_found_entity', array_merge([
                'title' => 'Категория',
                'notFoundText' => 'Категория с id ' . $id . ' не найдена',
            ], $this->requestData));
        }

        return view('App\Views\back\category\details', array_merge([
            'title' => 'Категория',
            'model' => $model,
            'result' => $category,
        ], $this->requestData));
    }

    public function create()
    {
        $session = \Config\Services::session();
        $model = new CategorySaveForm();
        $model->scenario = $model::SCENARIO_CREATE;
        
        if ($this->request->getMethod() == 'post') {
            $model->fill($this->paramsData);

            if ($model->validate() && $model->save()) {
                $session->destroy();

                return redirect()->to('/admin/categories/details/' . $model->category_id);
            } else {
                $session->setFlashdata('redirectError', $model->getFirstError());
                $model->file = null;
            }
        }

        return view('App\Views\back\category\create', array_merge([
            'title' => 'Добавить категорию',
            'model' => $model,
        ], $this->requestData));
    }

    public function edit($id)
    {
        $session = \Config\Services::session();
        $model = new CategorySaveForm();
        $model->scenario = $model::SCENARIO_EDIT;
        $categoryModel = new CategoryModel();
        $category = $categoryModel->getCategoryData($id);
        $model->fill((array)$category);
        
        if ($this->request->getMethod() == 'post') {
            $model->fill($this->paramsData);

            if ($model->validate() && $model->save()) {
                $session->destroy();

                return redirect()->to('/admin/categories/details/' . $model->category_id);
            } else {
                $session->setFlashdata('redirectError', $model->getFirstError());
                $model->file = null;
            }
        }

        return view('App\Views\back\category\edit', array_merge([
            'title' => 'Редактировать категорию',
            'model' => $model,
        ], $this->requestData));
    }

    public function delete($id)
    {
        $categoryModel = new CategoryModel();
        $category = $categoryModel
            ->where('category_id', $id)
            ->first();

        if (empty($category)) {
            return redirect()->back()->with('redirectError', 'Категория с id ' . $id . ' не найдена');
        }

        if (!$categoryModel->delete($category->category_id)) {
            return redirect()->back()->with('redirectError', 'Не удалось удалить категорию');
        } else {
            return redirect()->to('/admin/categories');
        }
    }
}
