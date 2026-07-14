<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Check if user has the required role.
     * Arguments will be passed via filter configuration, e.g. "role:admin,staff"
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // If not logged in, AuthFilter will handle it, but double check
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userRole = $session->get('role');

        // If no roles specified in arguments, allow access
        if (empty($arguments)) {
            return;
        }

        // Check if user's role is in the list of allowed roles
        if (!in_array($userRole, $arguments, true)) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak akses untuk halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
