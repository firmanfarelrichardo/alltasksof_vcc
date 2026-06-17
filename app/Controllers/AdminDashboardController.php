<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Consultation;

final class AdminDashboardController extends Controller
{
    public function index(): void
    {
        $adminId = (int) Session::get('user_id');
        $consultations = new Consultation();
        $summary = $consultations->summaryForAdmin($adminId);

        $this->view('admin.dashboard', ['summary' => $summary]);
    }
}
