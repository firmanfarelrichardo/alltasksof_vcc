<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Models\Consultation;
use App\Services\ConsultationService;

final class ConsultationController extends Controller
{
    public function __construct(
        private readonly Consultation $consultations = new Consultation(),
        private readonly ConsultationService $service = new ConsultationService()
    ) {
    }

    public function create(): void
    {
        $subServiceId = (int) ($_POST['sub_service_id'] ?? 0);
        $consultationId = $this->service->createWaitingPayment((int) Session::get('user_id'), $subServiceId);

        if ($consultationId === null) {
            Response::notFound();
            return;
        }

        Session::flash('success', 'Konsultasi dibuat. Silakan lanjutkan pembayaran Midtrans.');
        Response::redirect('/user/consultations/' . $consultationId . '/payment');
    }

    public function userHistory(): void
    {
        $this->view('user.consultations', [
            'consultations' => $this->consultations->userHistory((int) Session::get('user_id')),
        ]);
    }

    public function showForUser(string $id): void
    {
        $consultation = $this->consultations->findForUser((int) $id, (int) Session::get('user_id'));

        if ($consultation === null) {
            Response::notFound();
            return;
        }

        $this->view('user.consultation-detail', ['consultation' => $consultation]);
    }

    public function closeForAdmin(string $id): void
    {
        if (!$this->service->closeForAdmin((int) $id, (int) Session::get('user_id'))) {
            Response::forbidden();
            return;
        }

        Session::flash('success', 'Konsultasi ditutup.');
        Response::redirect('/admin/pipeline/consultations/closed');
    }

    public function superadminIndex(): void
    {
        $type   = $this->pipelineType((string) ($_GET['tab'] ?? 'all'));
        $search = trim((string) ($_GET['q'] ?? ''));
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $limit  = 15;
        $offset = ($page - 1) * $limit;

        $allowedSortKeys = ['created_at', 'user_name', 'category', 'amount', 'status', 'payment', 'paid_at'];
        $sortBy  = in_array($_GET['sort'] ?? '', $allowedSortKeys, true) ? $_GET['sort'] : 'created_at';
        $sortDir = (($_GET['dir'] ?? 'desc') === 'asc') ? 'asc' : 'desc';

        // --- Date filtering ---
        $period   = $_GET['period'] ?? '';
        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        $dateTo   = trim((string) ($_GET['date_to'] ?? ''));

        // Quick period shortcuts — override manual inputs
        if (in_array($period, ['week', 'month', 'year'], true)) {
            $dateFrom = match ($period) {
                'week'  => date('Y-m-d', strtotime('monday this week')),
                'month' => date('Y-m-01'),
                'year'  => date('Y-01-01'),
            };
            $dateTo = date('Y-m-d'); // today
        }

        // Validate date format
        $validFrom = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) ? $dateFrom : null;
        $validTo   = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)   ? $dateTo   : null;

        $this->view('superadmin.consultations', [
            'type'     => $type,
            'search'   => $search,
            'page'     => $page,
            'sortBy'   => $sortBy,
            'sortDir'  => $sortDir,
            'period'   => $period,
            'dateFrom' => $dateFrom,
            'dateTo'   => $dateTo,
            'total'    => $this->consultations->countPipelineForSuperadmin(
                $type,
                $search !== '' ? $search : null,
                $validFrom,
                $validTo
            ),
            'limit'    => $limit,
            'items'    => $this->consultations->pipelineForSuperadmin(
                $type,
                $search !== '' ? $search : null,
                $limit,
                $offset,
                $sortBy,
                $sortDir,
                $validFrom,
                $validTo
            ),
        ]);
    }

    private function pipelineType(string $type): string
    {
        return in_array($type, ['pending', 'cancelled', 'paid', 'active', 'closed', 'all'], true) ? $type : 'all';
    }
}

