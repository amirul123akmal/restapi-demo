<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ElectricUsageTable;
use App\Models\ApiTokenTrailModel;
use App\Models\ApiTokenModel;

class ElectricUsageController extends BaseController
{
    protected $helpers = ['api'];
    protected ElectricUsageTable $model;
    protected ApiTokenTrailModel $trailModel;

    public function __construct()
    {
        $this->model      = new ElectricUsageTable();
        $this->trailModel = new ApiTokenTrailModel();
    }

    /**
     * Resolve the api_token_id from the Bearer token in the request.
     */
    private function resolveTokenId(): ?int
    {
        $authHeader = $this->request->getServer('HTTP_AUTHORIZATION');
        if (!$authHeader) return null;

        $token = trim(str_replace('Bearer', '', $authHeader));
        $tokenModel = new ApiTokenModel();
        $record = $tokenModel->where('token', $token)->first();

        return $record ? (int) $record['id'] : null;
    }

    /**
     * Log an activity trail for the resolved token.
     */
    private function logTrail(string $activity): void
    {
        $tokenId = $this->resolveTokenId();
        if ($tokenId) {
            $this->trailModel->insert([
                'api_token_id' => $tokenId,
                'activity'     => $activity,
            ]);
        }
    }

    // ----------------------------------------------------------------
    // GET /api/electric-usage
    // ----------------------------------------------------------------
    public function index(): ResponseInterface
    {
        $records = $this->model->findAll();

        $this->logTrail('READ all electric usage records');

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $records,
        ]);
    }

    // ----------------------------------------------------------------
    // GET /api/electric-usage/:id
    // ----------------------------------------------------------------
    public function show(int $id): ResponseInterface
    {
        $record = $this->model->find($id);

        if (!$record) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'Record not found']);
        }

        $this->logTrail("READ electric usage record id={$id}");

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $record,
        ]);
    }

    // ----------------------------------------------------------------
    // POST /api/electric-usage
    // ----------------------------------------------------------------
    public function store(): ResponseInterface
    {
        $expected = [
            'record_date'   => 'date (required, format: YYYY-MM-DD)',
            'reading_value' => 'numeric (required)',
            'usage_kwh'     => 'numeric (required)',
        ];

        if ($errorResponse = require_json_body($expected)) {
            $this->logTrail("FAILED to Insert");
            return $errorResponse;
        }

        $rules = [
            'record_date'   => 'required|valid_date',
            'reading_value' => 'required|numeric',
            'usage_kwh'     => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => 'error',
                    'errors' => $this->validator->getErrors(),
                ]);
        }

        $data = [
            'record_date'   => $this->request->getJSON(true)['record_date']   ?? $this->request->getPost('record_date'),
            'reading_value' => $this->request->getJSON(true)['reading_value'] ?? $this->request->getPost('reading_value'),
            'usage_kwh'     => $this->request->getJSON(true)['usage_kwh']     ?? $this->request->getPost('usage_kwh'),
        ];

        $id = $this->model->insert($data, true);

        $this->logTrail("CREATE electric usage record id={$id}");

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'status'  => 'success',
                'message' => 'Record created',
                'id'      => $id,
            ]);
    }

    // ----------------------------------------------------------------
    // PUT /api/electric-usage/:id
    // ----------------------------------------------------------------
    public function update(int $id): ResponseInterface
    {
        $record = $this->model->find($id);

        if (!$record) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'Record not found']);
        }

        $expected = [
            'record_date'   => 'date (optional, format: YYYY-MM-DD)',
            'reading_value' => 'numeric (optional)',
            'usage_kwh'     => 'numeric (optional)',
        ];

        if ($errorResponse = require_json_body($expected)) {
            return $errorResponse;
        }

        $rules = [
            'record_date'   => 'permit_empty|valid_date',
            'reading_value' => 'permit_empty|numeric',
            'usage_kwh'     => 'permit_empty|numeric',
        ];

        if (!$this->validate($rules)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => 'error',
                    'errors' => $this->validator->getErrors(),
                ]);
        }

        $body = $this->request->getJSON(true) ?? [];

        $data = array_filter([
            'record_date'   => $body['record_date']   ?? null,
            'reading_value' => $body['reading_value'] ?? null,
            'usage_kwh'     => $body['usage_kwh']     ?? null,
        ], fn($v) => $v !== null);

        $this->model->update($id, $data);

        $this->logTrail("UPDATE electric usage record id={$id}");

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Record updated',
        ]);
    }

    // ----------------------------------------------------------------
    // DELETE /api/electric-usage/:id
    // ----------------------------------------------------------------
    public function destroy(int $id): ResponseInterface
    {
        $record = $this->model->find($id);

        if (!$record) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'Record not found']);
        }

        $this->model->delete($id);

        $this->logTrail("DELETE electric usage record id={$id}");

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Record deleted',
        ]);
    }
}
