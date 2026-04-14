<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ApiTokenModel;
use App\Models\ApiTokenTrailModel;

class UsageController extends BaseController
{
    public function index()
    {
        $model = new ApiTokenModel();
        $data = $model->findAll();
        return view('token', ['tokens' => $data]);
    }

    public function trail()
    {
        $model = new ApiTokenTrailModel();
        $data = $model->select('api_tokens_trail.*, api_tokens_trail.created_at as timestamp, api_tokens.name as api_name')
                      ->join('api_tokens', 'api_tokens.id = api_tokens_trail.api_token_id')
                      ->findAll();
        return view('trail', ['trails' => $data]);
    }

    public function store()
    {
        $model = new ApiTokenModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'token' => bin2hex(random_bytes(32)),
        ];
        $model->save($data);
        return redirect()->to('/token')->with('success', 'Token generated successfully.');
    }
}
