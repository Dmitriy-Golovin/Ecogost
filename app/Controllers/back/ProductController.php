<?php

namespace App\Controllers\back;

use App\Forms\back\product\ProductDeleteSecondaryFileForm;
use App\Forms\back\product\ProductSaveForm;
use App\Forms\back\product\ProductSaveSecondaryFileForm;
use App\Forms\back\product\ProductSearchForm;
use App\Models\ProductModel;
use CodeIgniter\API\ResponseTrait;

class ProductController extends BaseBackController
{
    use ResponseTrait;

    public function index()
    {
        $model = new ProductSearchForm();
        $model->fill($this->request->getGet());
        $searchResult = $model->search();

        $data = array_merge([
            'title' => 'Товары',
        ], $searchResult);

        return view('back/product/index', array_merge($data, $this->requestData));
    }

    public function details($id)
    {
        $model = new ProductModel();
        $product = $model->getProductData($id);

        if (empty($product)) {
            return view('App\Views\back\templates\not_found_entity', array_merge([
                'title' => 'Товар',
                'notFoundText' => 'Товар с id ' . $id . ' не найден',
            ], $this->requestData));
        }

        $product->file_secondary = $model->getSecondaryFileList($product->product_id);

        return view('App\Views\back\product\details', array_merge([
            'title' => 'Товар',
            'model' => $model,
            'result' => $product,
        ], $this->requestData));
    }

    public function create()
    {
        $session = \Config\Services::session();
        $model = new ProductSaveForm();
        $model->scenario = $model::SCENARIO_CREATE;
        
        if ($this->request->getMethod() == 'post') {
            $model->fill($this->paramsData);

            if ($model->validate() && $model->save()) {
                $session->destroy();

                return redirect()->to('/admin/products/details/' . $model->product_id);
            } else {
                $session->setFlashdata('redirectError', $model->getFirstError());
                $model->file = null;
            }
        }

        return view('App\Views\back\product\create', array_merge([
            'title' => 'Добавить товар',
            'model' => $model,
        ], $this->requestData));
    }

    public function edit($id)
    {
        $session = \Config\Services::session();
        $model = new ProductSaveForm();
        $model->scenario = $model::SCENARIO_EDIT;
        $productModel = new ProductModel();
        $product = $productModel->getProductData($id);
        $model->fill((array)$product);
        
        if ($this->request->getMethod() == 'post') {
            $model->fill($this->paramsData);

            if ($model->validate() && $model->save()) {
                $session->destroy();

                return redirect()->to('/admin/products/details/' . $model->product_id);
            } else {
                $session->setFlashdata('redirectError', $model->getFirstError());
                $model->file = null;
            }
        }

        return view('App\Views\back\product\edit', array_merge([
            'title' => 'Редактировать товар',
            'model' => $model,
        ], $this->requestData));
    }

    public function uploadSecondaryFileList($id)
    {
        $session = \Config\Services::session();
        $model = new ProductSaveSecondaryFileForm();
        $this->paramsData['product_id'] = $id;
        $model->fill($this->paramsData);

        if (!$model->validate() || !$model->save()) {
            $session->setFlashdata('redirectError', $model->getFirstError());
            $model->file_secondary = null;
        }

        return redirect()->to('/admin/products/details/' . $id);
    }

    public function deleteSecondaryFile()
    {
        if (!$this->request->isAJAX()) {
			throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
		}

        $model = new ProductDeleteSecondaryFileForm();
		$model->fill($this->paramsData);

		if ($model->validate() && $model->delete()) {

			return $this->respond([
				'res' => true,
				'csrf' => csrf_hash(),
			]);
		} else {
			return $this->respond([
				'res' => false,
				'errors' => $model->getErrors(),
				'csrf' => csrf_hash()
			]);
		}
    }

    public function hide($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (empty($product)) {
            return redirect()->back()->with('redirectError', 'Товар с id ' . $id . ' не найден');
        }

        $product->status = ProductModel::STATUS_DISABLED;

        if (!$productModel->save($product)) {
            return redirect()->back()->with('redirectError', 'Не удалось скрыть товар');
        }
        
        return redirect()->to('/admin/products/details/' . $id);
    }

    public function activate($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (empty($product)) {
            return redirect()->back()->with('redirectError', 'Товар с id ' . $id . ' не найден');
        }

        $product->status = ProductModel::STATUS_ACTIVE;

        if (!$productModel->save($product)) {
            return redirect()->back()->with('redirectError', 'Не удалось активировать товар');
        }
        
        return redirect()->to('/admin/products/details/' . $id);
    }

    public function delete($id)
    {
        $productModel = new ProductModel();
        $product = $productModel
            ->where('product_id', $id)
            ->first();

        if (empty($product)) {
            return redirect()->back()->with('redirectError', 'Товар с id ' . $id . ' не найден');
        }

        if (!$productModel->delete($product->product_id)) {
            return redirect()->back()->with('redirectError', 'Не удалось удалить товар');
        } else {
            return redirect()->to('/admin/products');
        }
    }
}