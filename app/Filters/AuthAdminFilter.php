<?php

namespace App\Filters;

use App\Libraries\Auth\AuthComponent;
use App\Models\RoleModel;
use App\Models\UserRoleModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthAdminFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = AuthComponent::getUser($request);

        if (empty($user)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $roleModel = new RoleModel();
        $userRole = $roleModel
            ->join(UserRoleModel::table() . ' as userRoleTable', 'userRoleTable.role_id = ' . RoleModel::table() . '.role_id')
            ->where('userRoleTable.user_id', $user->user_id)
            ->first();

        if ((int)$userRole->value !== RoleModel::ROLE_ADMIN) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $user->role = $userRole;
        $request->data['user'] = $user;

        $uri = service('uri');
        $uriSegments = $uri->getSegments();
        $request->data['activeItem'] = (count($uriSegments) > 0)
            ? $uri->getSegment(2)
            : '';
        $request->data['activeSubItem'] = (count($uriSegments) > 1)
            ? $uri->getSegment(3)
            : '';

        if ($request->getMethod() === 'post') {
            $request->paramsData = $request->getPost();

            $files = $request->getFiles();

            if (!empty($files)) {
                foreach ($files as $fileIndex => $file) {
                    if (is_array($file)) {
                        foreach ($file as $fileItem) {
                            if (!empty($fileItem->getError())) {
                                continue 2;
                            }
                        }
                    } else {
                        if (!empty($file->getError())) {
                            continue;
                        }
                    }
                    
                    $request->paramsData[$fileIndex] = $file;
                }
            }
        }

        if ($request->getMethod() === 'get') {
            $request->paramsData = $request->getGet();
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
