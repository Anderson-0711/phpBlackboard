<?php

declare(strict_types= 1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Client;
use App\Models\Project;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->view('dashboard/index', [
            'title' => 'Panel',
            'clientsCount' => count((new Client())->all()),
            'projectsCount' => count((new Project())->all()),
        ]);
    }
}