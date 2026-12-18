<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Route groups may pass role names such as auth:admin|owner.
        if (! empty($arguments)) {
            $allowedRoles = [];
            foreach ($arguments as $argument) {
                foreach (explode('|', (string) $argument) as $role) {
                    $role = trim($role);
                    if ($role !== '') {
                        $allowedRoles[] = $role;
                    }
                }
            }

            $currentRole = (string) session()->get('role');
            if ($allowedRoles !== [] && ! in_array($currentRole, $allowedRoles, true)) {
                $destination = $currentRole === 'kasir' ? 'gadai' : 'dashboard';
                return redirect()->to(base_url($destination))
                    ->with('error', 'Akses ditolak. Role akun Anda tidak memiliki izin membuka halaman ini.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
