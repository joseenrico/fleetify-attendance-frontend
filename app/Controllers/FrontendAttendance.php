<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class FrontendAttendance extends Controller
{
    protected $apiUrl = 'http://localhost:8080/attendance';
    protected $employeeUrl = 'http://localhost:8080/employees';
    protected $departmentUrl = 'http://localhost:8080/departments';

    /**
     * ==========================
     *  CLOCK IN
     * ==========================
     */
    public function clockIn()
    {
        $client = \Config\Services::curlrequest();

        if ($this->request->getMethod() === 'post') {
            $employeeId = $this->request->getPost('employee_id');

            try {
                $check = $client->get($this->apiUrl . '/check-today/' . $employeeId, ['http_errors' => false]);
                $already = json_decode($check->getBody(), true);

                if (!empty($already['status']) && $already['status'] === 'exists') {
                    return redirect()->to('/attendance/list')
                        ->with('error', 'Karyawan ini sudah melakukan Clock In hari ini!');
                }

                $response = $client->post($this->apiUrl . '/clock-in', [
                    'json' => ['employee_id' => $employeeId],
                    'http_errors' => false,
                ]);

                $result = json_decode($response->getBody(), true);
                if (!empty($result['success'])) {
                    return redirect()->to('/attendance/list')
                        ->with('success', 'Clock In berhasil untuk ' . $employeeId);
                } else {
                    return redirect()->to('/attendance/list')
                        ->with('error', $result['message'] ?? 'Clock In gagal!');
                }

            } catch (\Throwable $e) {
                log_message('error', 'ClockIn Error: ' . $e->getMessage());
                return redirect()->to('/attendance/list')
                    ->with('error', 'Gagal terhubung ke server absensi.');
            }
        }

        try {
            $response = $client->get($this->employeeUrl, ['http_errors' => false]);
            $data['employees'] = json_decode($response->getBody(), true) ?? [];
        } catch (\Throwable $e) {
            $data['employees'] = [];
        }

        return view('attendance/in', $data);
    }

    /**
     * ==========================
     *  CLOCK OUT FORM
     * ==========================
     */
    public function clockOutForm()
    {
        return view('attendance/out');
    }

    /**
     * ==========================
     *  CLOCK OUT PROCESS
     * ==========================
     */
    public function clockOut($attendanceCode)
    {
        $client = \Config\Services::curlrequest();

        try {
            $response = $client->put($this->apiUrl . '/clock-out/' . $attendanceCode, ['http_errors' => false]);
            $result = json_decode($response->getBody(), true);

            if (!empty($result['success'])) {
                return redirect()->to('/attendance/list')->with('success', 'Clock Out berhasil!');
            } else {
                return redirect()->to('/attendance/list')->with('error', $result['message'] ?? 'Clock Out gagal!');
            }

        } catch (\Throwable $e) {
            log_message('error', 'ClockOut Error: ' . $e->getMessage());
            return redirect()->to('/attendance/list')->with('error', 'Gagal terhubung ke server absensi.');
        }
    }

    /**
     * ==========================
     *  ATTENDANCE LIST (FILTER)
     * ==========================
     */
    public function list()
    {
        $client = \Config\Services::curlrequest();
        $query = [];

        if ($this->request->getGet('date')) {
            $query['date'] = $this->request->getGet('date');
        }
        if ($this->request->getGet('department_id')) {
            $query['department_id'] = $this->request->getGet('department_id');
        }

        try {
            $response = $client->get($this->apiUrl . '/list', ['query' => $query, 'http_errors' => false]);
            $data['attendances'] = json_decode($response->getBody(), true) ?? [];
        } catch (\Throwable $e) {
            $data['attendances'] = [];
        }

        try {
            $deptResponse = $client->get($this->departmentUrl, ['http_errors' => false]);
            $data['departments'] = json_decode($deptResponse->getBody(), true) ?? [];
        } catch (\Throwable $e) {
            $data['departments'] = [];
        }

        return view('attendance/list', $data);
    }
}
