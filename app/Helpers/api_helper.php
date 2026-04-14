<?php

if (!function_exists('require_json_body')) {
    /**
     * Checks if the request has a JSON body. If not, returns an error response with expected parameters.
     *
     * @param array $expectedParams Key-value pairs of expected parameters and their descriptions.
     * @return \CodeIgniter\HTTP\ResponseInterface|null
     */
    function require_json_body(array $expectedParams)
    {
        $request = \Config\Services::request();
        
        $body = $request->getJSON(true);
        if (empty($body)) {
            return \Config\Services::response()
                ->setStatusCode(400)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Request body is empty or not in valid JSON format.',
                    'expected_parameters' => $expectedParams
                ]);
        }

        return null;
    }
}
