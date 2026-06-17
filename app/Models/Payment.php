<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Payment
{
    public function createMidtransPending(int $userId, int $consultationId, int $subServiceId, string $orderId, float $amount): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO payments (user_id, consultation_id, sub_service_id, order_id, amount, provider, internal_status)
             VALUES (:user_id, :consultation_id, :sub_service_id, :order_id, :amount, "midtrans", "pending")'
        );
        $stmt->execute([
            'user_id' => $userId,
            'consultation_id' => $consultationId,
            'sub_service_id' => $subServiceId,
            'order_id' => $orderId,
            'amount' => $amount,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public function setSnapToken(int $id, string $snapToken): bool
    {
        $stmt = Database::connection()->prepare(
            'UPDATE payments SET snap_token = :snap_token WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'snap_token' => $snapToken]);

        return $stmt->rowCount() >= 0;
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.id, p.user_id, p.consultation_id, p.sub_service_id, p.order_id, p.amount, p.provider,
                    p.snap_token, p.payment_type, p.transaction_id, p.transaction_status, p.fraud_status,
                    p.internal_status, p.paid_at, p.created_at, p.updated_at,
                    c.status AS consultation_status, ss.name AS sub_service_name, sc.name AS category_name
             FROM payments p
             JOIN consultations c ON c.id = p.consultation_id
             JOIN sub_services ss ON ss.id = p.sub_service_id
             JOIN service_categories sc ON sc.id = ss.service_category_id
             WHERE p.id = :id AND p.user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function latestForConsultationUser(int $consultationId, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.id, p.user_id, p.consultation_id, p.sub_service_id, p.order_id, p.amount, p.provider,
                    p.snap_token, p.payment_type, p.transaction_id, p.transaction_status, p.fraud_status,
                    p.internal_status, p.paid_at, p.created_at, p.updated_at,
                    c.status AS consultation_status, ss.name AS sub_service_name, sc.name AS category_name
             FROM payments p
             JOIN consultations c ON c.id = p.consultation_id
             JOIN sub_services ss ON ss.id = p.sub_service_id
             JOIN service_categories sc ON sc.id = ss.service_category_id
             WHERE p.consultation_id = :consultation_id AND p.user_id = :user_id
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT 1'
        );
        $stmt->execute(['consultation_id' => $consultationId, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function findByOrderId(string $orderId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.*, c.status AS consultation_status
             FROM payments p
             JOIN consultations c ON c.id = p.consultation_id
             WHERE p.order_id = :order_id
             LIMIT 1'
        );
        $stmt->execute(['order_id' => $orderId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $row;
    }

    public function updateMidtransStatus(int $id, array $payload, string $internalStatus): bool
    {
        $paidAtSql = $internalStatus === 'paid' ? ', paid_at = COALESCE(paid_at, CURRENT_TIMESTAMP)' : '';

        $stmt = Database::connection()->prepare(
            'UPDATE payments
             SET payment_type = :payment_type,
                 transaction_id = :transaction_id,
                 transaction_status = :transaction_status,
                 fraud_status = :fraud_status,
                 internal_status = :internal_status' . $paidAtSql . '
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'payment_type' => $payload['payment_type'] ?? null,
            'transaction_id' => $payload['transaction_id'] ?? null,
            'transaction_status' => $payload['transaction_status'] ?? null,
            'fraud_status' => $payload['fraud_status'] ?? null,
            'internal_status' => $internalStatus,
        ]);

        return $stmt->rowCount() >= 0;
    }

    public function getTotalRevenue(): float
    {
        $stmt = Database::connection()->prepare(
            'SELECT SUM(amount) AS total FROM payments WHERE internal_status = "paid"'
        );
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return (float) ($row['total'] ?? 0);
    }

    public function getMonthlyRevenue(): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT DATE_FORMAT(paid_at, "%Y-%m") AS month_group,
                    DATE_FORMAT(paid_at, "%b %Y") AS label,
                    SUM(amount) AS total, COUNT(*) AS transactions
             FROM payments
             WHERE internal_status = "paid" AND paid_at >= DATE_SUB(CURRENT_DATE, INTERVAL 12 MONTH)
             GROUP BY month_group, label
             ORDER BY month_group ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWeeklyRevenue(): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT YEARWEEK(paid_at, 1) AS week_group,
                    CONCAT("W", WEEK(paid_at, 1), " ", YEAR(paid_at)) AS label,
                    SUM(amount) AS total, COUNT(*) AS transactions
             FROM payments
             WHERE internal_status = "paid" AND paid_at >= DATE_SUB(CURRENT_DATE, INTERVAL 10 WEEK)
             GROUP BY week_group, label
             ORDER BY week_group ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getYearlyRevenue(): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT YEAR(paid_at) AS year_group,
                    CAST(YEAR(paid_at) AS CHAR) AS label,
                    SUM(amount) AS total, COUNT(*) AS transactions
             FROM payments
             WHERE internal_status = "paid"
             GROUP BY year_group, label
             ORDER BY year_group ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ─────────────────────────────────────────
    // Finance Report Methods
    // ─────────────────────────────────────────

    private function dateWhere(?string $dateFrom, ?string $dateTo): array
    {
        $where  = '';
        $params = [];
        if ($dateFrom !== null && $dateFrom !== '') {
            $where .= ' AND p.paid_at >= :date_from';
            $params['date_from'] = $dateFrom . ' 00:00:00';
        }
        if ($dateTo !== null && $dateTo !== '') {
            $where .= ' AND p.paid_at <= :date_to';
            $params['date_to'] = $dateTo . ' 23:59:59';
        }
        return [$where, $params];
    }

    public function getFinanceSummary(?string $dateFrom = null, ?string $dateTo = null): array
    {
        [$dw, $dp] = $this->dateWhere($dateFrom, $dateTo);
        $stmt = Database::connection()->prepare(
            'SELECT
                COUNT(*) AS total_transactions,
                COALESCE(SUM(p.amount), 0) AS total_revenue,
                COALESCE(AVG(p.amount), 0) AS avg_transaction,
                COUNT(DISTINCT p.user_id) AS unique_users
             FROM payments p
             WHERE p.internal_status = "paid"' . $dw
        );
        $stmt->execute($dp);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getRevenueByCategory(?string $dateFrom = null, ?string $dateTo = null): array
    {
        [$dw, $dp] = $this->dateWhere($dateFrom, $dateTo);
        $stmt = Database::connection()->prepare(
            'SELECT sc.name AS category_name,
                    COUNT(*) AS transactions,
                    COALESCE(SUM(p.amount), 0) AS revenue
             FROM payments p
             JOIN sub_services ss ON ss.id = p.sub_service_id
             JOIN service_categories sc ON sc.id = ss.service_category_id
             WHERE p.internal_status = "paid"' . $dw . '
             GROUP BY sc.id, sc.name
             ORDER BY revenue DESC'
        );
        $stmt->execute($dp);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevenueByMonth(?string $dateFrom = null, ?string $dateTo = null): array
    {
        [$dw, $dp] = $this->dateWhere($dateFrom, $dateTo);
        // If no date range, default to last 12 months
        if ($dateFrom === null && $dateTo === null) {
            $dw     = ' AND p.paid_at >= DATE_SUB(CURRENT_DATE, INTERVAL 12 MONTH)';
            $dp     = [];
        }
        $stmt = Database::connection()->prepare(
            'SELECT DATE_FORMAT(p.paid_at, "%Y-%m") AS month_group,
                    DATE_FORMAT(p.paid_at, "%b %Y") AS month_label,
                    COUNT(*) AS transactions,
                    COALESCE(SUM(p.amount), 0) AS revenue
             FROM payments p
             WHERE p.internal_status = "paid"' . $dw . '
             GROUP BY month_group, month_label
             ORDER BY month_group ASC'
        );
        $stmt->execute($dp);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFinanceReport(
        ?string $dateFrom,
        ?string $dateTo,
        ?string $search,
        int $limit,
        int $offset,
        string $sortBy = 'paid_at',
        string $sortDir = 'DESC'
    ): array {
        [$dw, $dp] = $this->dateWhere($dateFrom, $dateTo);
        $dp['limit']  = $limit;
        $dp['offset'] = $offset;

        if ($search !== null && $search !== '') {
            $dw .= ' AND (u.name LIKE :search OR u.email LIKE :search2 OR sc.name LIKE :search3 OR ss.name LIKE :search4 OR p.order_id LIKE :search5)';
            $kw = '%' . $search . '%';
            $dp += ['search' => $kw, 'search2' => $kw, 'search3' => $kw, 'search4' => $kw, 'search5' => $kw];
        }

        $allowed  = ['paid_at' => 'p.paid_at', 'amount' => 'p.amount', 'user_name' => 'u.name',
                     'category' => 'sc.name', 'sub_service' => 'ss.name', 'created_at' => 'p.created_at'];
        $orderCol = $allowed[$sortBy] ?? 'p.paid_at';
        $orderDir = strtoupper($sortDir) === 'ASC' ? 'ASC' : 'DESC';

        $stmt = Database::connection()->prepare(
            'SELECT p.id, p.order_id, p.amount, p.payment_type, p.internal_status,
                    p.transaction_status, p.paid_at, p.created_at,
                    u.name AS user_name, u.email AS user_email,
                    ss.name AS sub_service_name, sc.name AS category_name
             FROM payments p
             JOIN sub_services ss ON ss.id = p.sub_service_id
             JOIN service_categories sc ON sc.id = ss.service_category_id
             JOIN users u ON u.id = p.user_id
             WHERE p.internal_status = "paid"' . $dw . '
             ORDER BY ' . $orderCol . ' ' . $orderDir . ', p.id DESC
             LIMIT :limit OFFSET :offset'
        );
        foreach ($dp as $k => $v) {
            $stmt->bindValue($k, $v, in_array($k, ['limit', 'offset'], true) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countFinanceReport(?string $dateFrom, ?string $dateTo, ?string $search): int
    {
        [$dw, $dp] = $this->dateWhere($dateFrom, $dateTo);

        if ($search !== null && $search !== '') {
            $dw .= ' AND (u.name LIKE :search OR u.email LIKE :search2 OR sc.name LIKE :search3 OR ss.name LIKE :search4 OR p.order_id LIKE :search5)';
            $kw = '%' . $search . '%';
            $dp += ['search' => $kw, 'search2' => $kw, 'search3' => $kw, 'search4' => $kw, 'search5' => $kw];
        }

        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM payments p
             JOIN sub_services ss ON ss.id = p.sub_service_id
             JOIN service_categories sc ON sc.id = ss.service_category_id
             JOIN users u ON u.id = p.user_id
             WHERE p.internal_status = "paid"' . $dw
        );
        $stmt->execute($dp);
        return (int) $stmt->fetchColumn();
    }
}
