<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Consultation;

final class UserDashboardController extends Controller
{
    public function __construct(
        private readonly Consultation $consultations = new Consultation()
    ) {
    }

    public function index(): void
    {
        $userId  = (int) Session::get('user_id');
        $history = $this->consultations->userHistory($userId);

        // Status counters
        $stats = ['waiting_payment' => 0, 'active' => 0, 'closed' => 0, 'cancelled' => 0, 'paid' => 0];
        $totalSpent = 0.0;
        foreach ($history as $c) {
            $s = $c['status'] ?? 'waiting_payment';
            if (isset($stats[$s])) $stats[$s]++;
            if (($c['internal_status'] ?? '') === 'paid') {
                $totalSpent += (float)($c['amount'] ?? 0);
            }
        }

        // Monthly spending for chart (last 6 months)
        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthly[date('M Y', strtotime("-$i months"))] = 0;
        }
        foreach ($history as $c) {
            if (($c['internal_status'] ?? '') === 'paid' && !empty($c['created_at'])) {
                $key = date('M Y', strtotime($c['created_at']));
                if (isset($monthly[$key])) {
                    $monthly[$key] += (float)($c['amount'] ?? 0);
                }
            }
        }

        $this->view('user.dashboard', [
            'history'     => array_slice($history, 0, 5),   // 5 terbaru
            'totalAll'    => count($history),
            'stats'       => $stats,
            'totalSpent'  => $totalSpent,
            'monthly'     => $monthly,
        ]);
    }
}
