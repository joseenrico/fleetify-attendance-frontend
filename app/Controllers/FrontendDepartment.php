<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class FrontendDepartment extends Controller
{
    protected $apiUrl = 'http://localhost:8080/departments';

    public function index()
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($this->apiUrl, ['http_errors' => false]);
            $statusCode = $response->getStatusCode();
            
            if ($statusCode === 200) {
                $body = json_decode($response->getBody(), true);
                $data['departments'] = $body['data'] ?? $body ?? [];
            } else {
                log_message('error', 'API returned status: ' . $statusCode);
                $data['departments'] = [];
                session()->setFlashdata('error', 'Gagal mengambil data department');
            }
        } catch (\Exception $e) {
            log_message('error', 'Fetch departments error: ' . $e->getMessage());
            $data['departments'] = [];
            session()->setFlashdata('error', 'Error: ' . $e->getMessage());
        }
        
        return view('departments/index', $data);
    }

    public function create()
    {
        if ($this->request->getMethod() === 'post') {
            $postData = [
                'department_name' => $this->request->getPost('department_name'),
                'max_clock_in_time' => $this->request->getPost('max_clock_in_time'),
                'max_clock_out_time' => $this->request->getPost('max_clock_out_time'),
            ];
            
            log_message('info', 'Creating department: ' . json_encode($postData));
            
            try {
                $client = \Config\Services::curlrequest();
                
                $response = $client->request('POST', $this->apiUrl, [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json'
                    ],
                    'json' => $postData,
                    'http_errors' => false,
                    'timeout' => 10
                ]);
                
                $statusCode = $response->getStatusCode();
                $responseBody = $response->getBody();
                
                log_message('info', 'API Status: ' . $statusCode);
                log_message('info', 'API Response: ' . $responseBody);
                
                if ($statusCode >= 200 && $statusCode < 300) {
                    session()->setFlashdata('success', 'Department berhasil dibuat!');
                    return redirect()->to('/departments');
                } else {
                    $error = json_decode($responseBody, true);
                    session()->setFlashdata('error', 'Gagal: ' . ($error['message'] ?? $responseBody));
                }
                
            } catch (\Exception $e) {
                log_message('error', 'Create exception: ' . $e->getMessage());
                session()->setFlashdata('error', 'Error: ' . $e->getMessage());
            }
        }
        
        return view('departments/create');
    }

    public function edit($id)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($this->apiUrl . '/' . $id, ['http_errors' => false]);
            $statusCode = $response->getStatusCode();
            
            if ($statusCode !== 200) {
                session()->setFlashdata('error', 'Department tidak ditemukan');
                return redirect()->to('/departments');
            }
            
            $body = json_decode($response->getBody(), true);
            $data['department'] = $body['data'] ?? $body ?? [];
            
            if ($this->request->getMethod() === 'post') {
                $postData = [
                    'department_name' => $this->request->getPost('department_name'),
                    'max_clock_in_time' => $this->request->getPost('max_clock_in_time'),
                    'max_clock_out_time' => $this->request->getPost('max_clock_out_time'),
                ];
                
                log_message('info', 'Updating department ' . $id . ': ' . json_encode($postData));
                
                $updateResponse = $client->request('PUT', $this->apiUrl . '/' . $id, [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json'
                    ],
                    'json' => $postData,
                    'http_errors' => false
                ]);
                
                if ($updateResponse->getStatusCode() < 300) {
                    session()->setFlashdata('success', 'Department berhasil diupdate!');
                    return redirect()->to('/departments');
                } else {
                    session()->setFlashdata('error', 'Gagal update: ' . $updateResponse->getBody());
                }
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Edit error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Error: ' . $e->getMessage());
            return redirect()->to('/departments');
        }
        
        return view('departments/edit', $data);
    }

    public function delete($id)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->delete($this->apiUrl . '/' . $id, [
                'http_errors' => false,
                'timeout' => 10
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode >= 200 && $statusCode < 300) {
                session()->setFlashdata('success', 'Department berhasil dihapus!');
            } else {
                session()->setFlashdata('error', 'Gagal hapus: ' . $response->getBody());
            }
        } catch (\Exception $e) {
            log_message('error', 'Delete error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Error: ' . $e->getMessage());
        }
        
        return redirect()->to('/departments');
    }
}