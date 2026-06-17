<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Models\Consultation;
use App\Models\Payment;
use App\Services\MidtransService;
use App\Services\PaymentService;
use Throwable;

final class PaymentController extends Controller
{
    public function __construct(
        private readonly Consultation $consultations = new Consultation(),
        private readonly Payment $payments = new Payment(),
        private readonly PaymentService $service = new PaymentService(),
        private readonly MidtransService $midtrans = new MidtransService()
    ) {
    }

    public function show(string $consultationId): void
    {
        $consultation = $this->consultations->findForUser((int) $consultationId, (int) Session::get('user_id'));

        if ($consultation === null) {
            Response::notFound();
            return;
        }

        $payment = $this->payments->latestForConsultationUser((int) $consultationId, (int) Session::get('user_id'));

        $this->view('user.payment', [
            'consultation' => $consultation,
            'payment' => $payment,
            'snapScriptUrl' => $this->midtrans->snapScriptUrl(),
            'midtransClientKey' => $this->midtrans->clientKey(),
        ]);
    }

    public function create(string $consultationId): void
    {
        try {
            $payment = $this->service->createSnapPayment((int) $consultationId, (int) Session::get('user_id'));
        } catch (Throwable) {
            Session::flash('error', 'Pembayaran belum dapat dibuat. Periksa konfigurasi Midtrans Sandbox.');
            Response::redirect('/user/consultations/' . $consultationId . '/payment');
            return;
        }

        if ($payment === null) {
            Response::notFound();
            return;
        }

        Session::flash('success', 'Transaksi Midtrans berhasil dibuat.');
        Response::redirect('/user/consultations/' . $consultationId . '/payment');
    }

    /** AJAX: create snap payment → return JSON with snap_token (no redirect) */
    public function createApi(string $consultationId): void
    {
        try {
            $payment = $this->service->createSnapPayment((int) $consultationId, (int) Session::get('user_id'));
        } catch (Throwable $e) {
            Response::json(['success' => false, 'message' => 'Gagal membuat transaksi: ' . $e->getMessage()], 422);
            return;
        }

        if ($payment === null) {
            Response::json(['success' => false, 'message' => 'Konsultasi tidak ditemukan.'], 404);
            return;
        }

        Response::json([
            'success'    => true,
            'snap_token' => $payment['snap_token'] ?? null,
            'payment_id' => $payment['id'],
            'order_id'   => $payment['order_id'],
        ]);
    }

    public function showStatus(string $paymentId): void
    {
        $payment = $this->payments->findForUser((int) $paymentId, (int) Session::get('user_id'));
        if ($payment === null) {
            Response::notFound();
            return;
        }

        Response::redirect('/user/consultations/' . $payment['consultation_id']);
    }

    public function statusApi(string $paymentId): void
    {
        $payment = $this->payments->findForUser((int) $paymentId, (int) Session::get('user_id'));
        if ($payment === null) {
            Response::notFound();
            return;
        }

        Response::json([
            'success' => true,
            'data' => [
                'payment_id' => (int) $payment['id'],
                'order_id' => $payment['order_id'],
                'payment_status' => $payment['internal_status'],
                'consultation_status' => $payment['consultation_status'],
            ],
        ]);
    }

    public function refreshStatus(string $paymentId): void
    {
        $isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';

        try {
            $payment = $this->service->refreshStatus((int) $paymentId, (int) Session::get('user_id'));
        } catch (Throwable) {
            if ($isAjax) {
                Response::json(['success' => false, 'message' => 'Gagal menyegarkan status dari Midtrans.'], 422);
                return;
            }
            Session::flash('error', 'Status pembayaran belum dapat disegarkan dari Midtrans.');
            Response::redirect('/user/payments/' . $paymentId);
            return;
        }

        if ($payment === null) {
            $isAjax ? Response::json(['success' => false, 'message' => 'Pembayaran tidak ditemukan.'], 404)
                    : Response::notFound();
            return;
        }

        if ($isAjax) {
            Response::json([
                'success'    => true,
                'status'     => $payment['internal_status'],
                'consult_id' => $payment['consultation_id'],
            ]);
            return;
        }

        Session::flash('success', 'Status pembayaran berhasil disegarkan dari Midtrans.');
        Response::redirect('/user/consultations/' . $payment['consultation_id']);
    }

    public function finish(): void
    {
        Session::flash('success', '✅ Pembayaran berhasil diproses! Status konsultasi Anda akan diperbarui dalam beberapa saat.');
        $this->redirectToPaymentPage();
    }

    public function unfinish(): void
    {
        Session::flash('error', 'Pembayaran belum selesai. Jika sudah mentransfer, klik Refresh Status di halaman pembayaran.');
        $this->redirectToPaymentPage();
    }

    public function error(): void
    {
        Session::flash('error', 'Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
        $this->redirectToPaymentPage();
    }

    /**
     * AJAX: Regenerate snap token for an existing pending payment
     * (needed when old token was created with wrong redirect URLs)
     */
    public function regenerateToken(string $consultationId): void
    {
        $isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';

        try {
            $payment = $this->service->regenerateSnapToken((int) $consultationId, (int) Session::get('user_id'));
        } catch (Throwable $e) {
            if ($isAjax) {
                Response::json(['success' => false, 'message' => 'Gagal regenerate token: ' . $e->getMessage()], 422);
                return;
            }
            Session::flash('error', 'Gagal membuat ulang token pembayaran.');
            Response::redirect('/user/consultations/' . $consultationId . '/payment');
            return;
        }

        if ($payment === null) {
            $isAjax ? Response::json(['success' => false, 'message' => 'Konsultasi tidak ditemukan.'], 404)
                    : Response::notFound();
            return;
        }

        Response::json([
            'success'    => true,
            'snap_token' => $payment['snap_token'],
            'payment_id' => $payment['id'],
            'order_id'   => $payment['order_id'],
        ]);
    }

    /**
     * After Midtrans redirect, go back to the specific payment page
     * Midtrans appends ?order_id=CONSULT-18-xxx to the redirect URL
     */
    private function redirectToPaymentPage(): void
    {
        $orderId = $_GET['order_id'] ?? null;

        if ($orderId !== null) {
            $payment = $this->payments->findByOrderId((string) $orderId);
            if ($payment !== null) {
                Response::redirect('/user/consultations/' . $payment['consultation_id'] . '/payment');
                return;
            }
        }

        Response::redirect('/user/consultations');
    }
}
