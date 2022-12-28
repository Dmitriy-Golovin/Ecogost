<?php

namespace App\Controllers\back;

use App\Forms\back\user\UserSaveForm;
use App\Forms\back\user\UserSearchForm;
use App\Models\UserModel;

class UserController extends BaseBackController
{
    public function index()
    {
        $model = new UserSearchForm();
        $model->fill($this->request->getGet());
        $searchResult = $model->search();

        $data = array_merge([
            'title' => 'Пользователи',
        ], $searchResult);

        return view('back/user/index', array_merge($data, $this->requestData));
    }

    public function details($id)
    {
        $model = new UserModel();
        $user = $model->getUserData($id, true);

        if (empty($user)) {
            return view('App\Views\back\templates\not_found_entity', array_merge([
                'title' => 'Пользователь',
                'notFoundText' => 'Пользователь с id ' . $id . ' не найден',
            ], $this->requestData));
        }

        return view('App\Views\back\user\details', array_merge([
            'title' => 'Пользователь',
            'model' => $model,
            'result' => $user,
        ], $this->requestData));
    }

    public function create()
    {
        $session = \Config\Services::session();
        $model = new UserSaveForm();
        $model->scenario = $model::SCENARIO_CREATE;
        
        if ($this->request->getMethod() == 'post') {
            $model->fill($this->paramsData);

            if ($model->validate() && $model->save()) {
                $session->destroy();

                return redirect()->to('/admin/users/details/' . $model->user_id);
            } else {
                $session->setFlashdata('redirectError', $model->getFirstError());
            }
        }

        return view('App\Views\back\user\create', array_merge([
            'title' => 'Добавить пользователя',
            'model' => $model,
        ], $this->requestData));
    }

    public function edit($id)
    {
        $session = \Config\Services::session();
        $model = new UserSaveForm();
        $model->scenario = $model::SCENARIO_UPDATE;
        $userModel = new UserModel();
        $user = $userModel->getUserData($id);
        $model->fill((array)$user);
        
        if ($this->request->getMethod() == 'post') {
            $model->fill($this->paramsData);

            if ($model->validate() && $model->save()) {
                $session->destroy();

                return redirect()->to('/admin/users/details/' . $model->user_id);
            } else {
                $session->setFlashdata('redirectError', $model->getFirstError());
            }
        }

        return view('App\Views\back\user\edit', array_merge([
            'title' => 'Редактировать пользователя',
            'model' => $model,
        ], $this->requestData));
    }

    public function delete($id)
    {
        if ((int)$this->requestData['user']->user_id === (int)$id) {
            return redirect()->to('/admin/users/details/' . $id);
        }

        $userModel = new UserModel();
        $user = $userModel
            ->where('user_id', $id)
            ->where('deleted_at', null)
            ->withDeleted()
            ->first();

        if (empty($user)) {
            return redirect()->back()->with('redirectError', 'Пользователь с id ' . $id . ' не найден');
        }

        if (!$userModel->delete($user->user_id)) {
            return redirect()->back()->with('redirectError', 'Не удалось удалить пользователя');
        } else {
            return redirect()->to('/admin/users/details/' . $id);
        }
    }

    public function restore($id)
    {
        $userModel = new UserModel();
        $user = $userModel
            ->where('user_id', $id)
            ->where('deleted_at is not', null)
            ->withDeleted()
            ->first();

        if (empty($user)) {
            return redirect()->back()->with('redirectError', 'Пользователь с id ' . $id . ' не найден');
        }

        $userRestoreQuery = $userModel->builder()
            ->where('user_id', $id)
            ->set(['deleted_at' => null]);

        if (!$userRestoreQuery->update()) {
            return redirect()->back()->with('redirectError', 'Не удалось восстановить пользователя');
        } else {
            return redirect()->to('/admin/users/details/' . $id);
        }
    }
}
