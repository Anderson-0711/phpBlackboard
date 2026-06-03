<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Client;
use App\Models\Project;
use App\Services\PdfReport;

final class ReportController extends Controller
{
    public function clients(): void
    {
        $this->requireAuth();
        $pdf = new PdfReport();
        $pdf->title('Reporte de clientes - ' . APP_NAME);

        foreach ((new Client())->all() as $client) {
            $pdf->text('Cliente: ' . $client['name']);
            $pdf->text('Empresa: ' . ($client['company'] ?: 'Sin empresa'));
            $pdf->text('Email: ' . $client['email'] . ' | Telefono: ' . $client['phone']);
            $pdf->spacer();
        }

        $pdf->output('reporte-clientes.pdf');
    }

    public function projects(): void
    {
        $this->requireAuth();
        $pdf = new PdfReport();
        $pdf->title('Reporte de proyectos - ' . APP_NAME);

        foreach ((new Project())->all() as $project) {
            $pdf->text('Proyecto: ' . $project['name']);
            $pdf->text('Cliente: ' . $project['client_name'] . ' | Estado: ' . $project['status']);
            $pdf->text('Fechas: ' . $project['start_date'] . ' - ' . $project['end_date'] . ' | Presupuesto: ' . $project['budget']);
            $pdf->spacer();
        }

        $pdf->output('reporte-proyectos.pdf');
    }
}