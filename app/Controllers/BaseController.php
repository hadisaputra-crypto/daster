<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\VisitorModel;

class BaseController extends Controller
{
    protected $helpers = ['setting', 'url', 'form'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->trackVisitor();
    }

    private function trackVisitor(): void
    {
        $ip = service('request')->getIPAddress();
        $model = new VisitorModel();

        if (!$model->hasVisitedToday($ip)) {
            $model->save([
                'ip_address' => $ip,
                'user_agent' => service('request')->getUserAgent(),
            ]);
            $model->incrementTotal();
        }

        // Share total count with all views
        $total = $model->getTotal();
        service('renderer')->setData(['visitor_count' => $total]);
    }
}
