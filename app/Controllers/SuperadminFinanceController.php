<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Payment;

final class SuperadminFinanceController extends Controller
{
    public function __construct(private readonly Payment $payments = new Payment()) {}

    public function index(): void
    {
        $search  = trim((string) ($_GET['q'] ?? ''));
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $limit   = 20;
        $offset  = ($page - 1) * $limit;

        $allowedSortKeys = ['paid_at', 'amount', 'user_name', 'category', 'sub_service', 'created_at'];
        $sortBy  = in_array($_GET['sort'] ?? '', $allowedSortKeys, true) ? $_GET['sort'] : 'paid_at';
        $sortDir = (($_GET['dir'] ?? 'desc') === 'asc') ? 'asc' : 'desc';

        // Date filtering
        $period   = $_GET['period'] ?? '';
        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        $dateTo   = trim((string) ($_GET['date_to'] ?? ''));

        if (in_array($period, ['week', 'month', 'quarter', 'year'], true)) {
            $dateFrom = match ($period) {
                'week'    => date('Y-m-d', strtotime('monday this week')),
                'month'   => date('Y-m-01'),
                'quarter' => date('Y-m-01', mktime(0, 0, 0, (int)(ceil((int)date('n') / 3) - 1) * 3 + 1, 1)),
                'year'    => date('Y-01-01'),
            };
            $dateTo = date('Y-m-d');
        }

        $validFrom = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) ? $dateFrom : null;
        $validTo   = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)   ? $dateTo   : null;
        $searchArg = $search !== '' ? $search : null;

        $this->view('superadmin.finance', [
            'search'      => $search,
            'page'        => $page,
            'limit'       => $limit,
            'sortBy'      => $sortBy,
            'sortDir'     => $sortDir,
            'period'      => $period,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
            'summary'     => $this->payments->getFinanceSummary($validFrom, $validTo),
            'byCategory'  => $this->payments->getRevenueByCategory($validFrom, $validTo),
            'byWeek'      => $this->payments->getWeeklyRevenue(),
            'byMonth'     => $this->payments->getMonthlyRevenue(),
            'byYear'      => $this->payments->getYearlyRevenue(),
            'total'       => $this->payments->countFinanceReport($validFrom, $validTo, $searchArg),
            'items'       => $this->payments->getFinanceReport($validFrom, $validTo, $searchArg, $limit, $offset, $sortBy, $sortDir),
        ]);
    }
}
