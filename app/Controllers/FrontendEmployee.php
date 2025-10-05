<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class FrontendEmployee extends Controller
{
    protected $apiUrl = 'http://localhost:8080/employees';

    public function index()
    {
        $client = \Config\Services::curlrequest();
        $response = $client->get($this->apiUrl, ['http_errors' => false]);
        $data['employees'] = json_decode($response->getBody(), true) ?? [];
        return view('employees/index', $data);
    }

    public function create()
    {
        $client = \Config\Services::curlrequest();

        $deptResponse = $client->get('http://localhost:8080/departments', ['http_errors' => false]);
        $data['departments'] = json_decode($deptResponse->getBody(), true) ?? [];

        if ($this->request->getMethod() === 'post') {
            $payload = [
                'employee_id'   => $this->request->getPost('employee_id'),
                'department_id' => $this->request->getPost('department_id'),
                'name'          => $this->request->getPost('name'),
                'address'       => $this->request->getPost('address'),
            ];

            $client->post($this->apiUrl, [
                'json' => $payload,
                'http_errors' => false
            ]);

            return redirect()->to('/employees');
        }

        return view('employees/create', $data);
    }

    public function edit($id)
    {
        $client = \Config\Services::curlrequest();

        $response = $client->get($this->apiUrl . '/' . $id, ['http_errors' => false]);
        $data['employee'] = json_decode($response->getBody(), true) ?? [];

        $deptResponse = $client->get('http://localhost:8080/departments', ['http_errors' => false]);
        $data['departments'] = json_decode($deptResponse->getBody(), true) ?? [];

        if ($this->request->getMethod() === 'post') {
            $payload = [
                'employee_id'   => $this->request->getPost('employee_id'),
                'department_id' => $this->request->getPost('department_id'),
                'name'          => $this->request->getPost('name'),
                'address'       => $this->request->getPost('address'),
            ];

            $client->put($this->apiUrl . '/' . $id, [
                'json' => $payload,
                'http_errors' => false
            ]);

            return redirect()->to('/employees');
        }

        return view('employees/edit', $data);
    }

    public function delete($id)
    {
        $client = \Config\Services::curlrequest();
        $client->delete($this->apiUrl . '/' . $id, ['http_errors' => false]);
        return redirect()->to('/employees');
    }
}
