<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Consultation;
use App\Models\Payment;
use App\Models\User;

final class SuperadminDashboardController extends Controller
{
    public function index(): void
    {
        $userModel    = new User();
        $consultModel = new Consultation();
        $paymentModel = new Payment();

        $userStats    = $userModel->getGlobalStats();
        $consultStats = $consultModel->getGlobalStats();
        $totalRevenue = $paymentModel->getTotalRevenue();

        $this->view('superadmin.dashboard', [
            'userStats'      => $userStats,
            'consultStats'   => $consultStats,
            'totalRevenue'   => $totalRevenue,
            'weeklyRevenue'  => $paymentModel->getWeeklyRevenue(),
            'monthlyRevenue' => $paymentModel->getMonthlyRevenue(),
            'yearlyRevenue'  => $paymentModel->getYearlyRevenue(),
        ]);
    }
}
