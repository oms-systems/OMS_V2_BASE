<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;



class GroupAccessFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('access');
        $uri = service('uri'); // ✅ use CI4 service to get URI object
        $group = $uri->getSegment(1);

        if (!hasGroupAccess($group)) {
            return redirect()->to('/no-access')->with('error', 'Access denied to this section.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Not used
    }
}
