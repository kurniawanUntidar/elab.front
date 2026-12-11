<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('token')) {
            return redirect()->to('/');
        }

        helper('form');
        $error = null;
        $identifier = '';

        if ($this->request->getMethod() === 'POST') {
            $identifier = $this->request->getPost('identifier');
            $passwd = $this->request->getPost('password');

            try {
                $client  = \Config\Services::curlrequest();
                $resp    = $client->request('POST', 'http://localhost:8090/index.php/login', [
                    'json'        => ['identifier' => $identifier, 'password' => $passwd],
                    'http_errors' => false,
                ]);
                
                $body = $resp->getBody();
                $payload = json_decode($body, true);

                if ($resp->getStatusCode() === 200 && !empty($payload['token'])) {
                    session()->set('token', $payload['token']);
                    session()->set('username', $payload['username'] ?? '');
                    session()->set('role', $payload['role'] ?? '');

                    // Redirect based on role
                    return match ((int)$payload['role']) {
                        1       => redirect()->to('/admin'),
                        2       => redirect()->to('/mahasiswa'),
                        3       => redirect()->to('/laboran'),
                        4       => redirect()->to('/external'),
                        default => redirect()->to('/dashboard'),
                    };
                }
                $error = $payload['message'] ?? 'Login gagal. Periksa email/username & password.';
            } catch (\Throwable $e) {
                $error = 'Backend tidak terjangkau: ' . $e->getMessage();
            }
        }

        return view('login', ['error' => $error, 'identifier' => $identifier]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
