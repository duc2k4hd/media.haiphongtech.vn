<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\Lead;
use Core\Request;
use Core\View;

defined('HPT_APP') or exit;

/** CRM mini: lọc, cập nhật trạng thái/ghi chú, xuất CSV. */
final class LeadController extends AdminController
{
    private const PER_PAGE = 20;

    public function index(): void
    {
        $filter = $this->filter();
        [$where, $params] = Lead::where($filter);
        $this->admin('leads/index', [
            'title'  => 'Yêu cầu báo giá',
            'filter' => $filter,
            'counts' => Lead::statusCounts(),
            'result' => Lead::paginate((int) Request::query('page', '1'), self::PER_PAGE, $where, $params),
        ]);
    }

    /** Trả HTML bảng kết quả cho tìm kiếm tức thì. */
    public function rows(): void
    {
        $filter = $this->filter();
        [$where, $params] = Lead::where($filter);
        $result = Lead::paginate((int) Request::query('page', '1'), self::PER_PAGE, $where, $params);
        header('Cache-Control: no-store');
        $this->json([
            'ok'    => true,
            'total' => $result['total'],
            'html'  => View::render('admin/leads/rows', ['result' => $result], null),
        ]);
    }

    public function update(int $id): void
    {
        $lead = Lead::find($id) ?? $this->notFound();
        $input = Request::all();
        $data = [];
        if (isset($input['status'])) {
            if (!isset(Lead::STATUSES[Request::input('status')])) {
                $this->respond('Trạng thái không hợp lệ.', '/admin/leads', false);
                return;
            }
            $data['status'] = Request::input('status');
        }
        if (isset($input['internal_note'])) {
            $data['internal_note'] = mb_substr(Request::input('internal_note'), 0, 3000);
        }
        if ($data !== []) {
            Lead::update($id, $data);
            ActivityLog::record('lead_update', 'leads', $id, $lead['full_name'] . ' · ' . implode(', ', array_keys($data)));
        }
        $this->respond('Đã cập nhật yêu cầu.', '/admin/leads');
    }

    public function destroy(int $id): void
    {
        $this->requireAdmin();
        $lead = Lead::find($id) ?? $this->notFound();
        Lead::delete($id);
        ActivityLog::record('delete', 'leads', $id, (string) $lead['full_name']);
        $this->respond('Đã xóa yêu cầu.', '/admin/leads');
    }

    /** CSV UTF-8 BOM, mở đúng tiếng Việt trong Excel. */
    public function export(): void
    {
        [$where, $params] = Lead::where($this->filter());
        $rows = Lead::db()->fetchAll("SELECT * FROM leads WHERE {$where} ORDER BY created_at DESC, id DESC LIMIT 10000", $params);
        ActivityLog::record('export', 'leads', null, count($rows) . ' dòng');

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="hpt-leads-' . date('Ymd-His') . '.csv"');
        header('Cache-Control: no-store');

        $output = fopen('php://output', 'wb');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Mã', 'Ngày gửi', 'Họ tên', 'Điện thoại', 'Email', 'Đơn vị', 'Nhu cầu', 'Mã thiết bị', 'Nội dung', 'Kênh', 'Trang', 'Trạng thái', 'Ghi chú'], ',', '"', '');
        foreach ($rows as $row) {
            $cells = [
                $row['id'], format_date($row['created_at'], 'd/m/Y H:i'), $row['full_name'], $row['phone'], $row['email'],
                $row['company'], $row['service_interest'], $row['product_code'], $row['message'],
                Lead::CHANNELS[$row['source_channel']] ?? $row['source_channel'], $row['source_page'],
                Lead::STATUSES[$row['status']] ?? $row['status'], $row['internal_note'],
            ];
            $cells = array_map(static function (mixed $value): string {
                $value = (string) ($value ?? '');
                // Chống công thức độc trong Excel.
                return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
            }, $cells);
            // Giữ số 0 đầu của số điện thoại.
            $cells[3] = "\t" . ltrim($cells[3], "'");
            fputcsv($output, $cells, ',', '"', '');
        }
        fclose($output);
    }

    /** @return array{status: string, channel: string, from: string, to: string, q: string} */
    private function filter(): array
    {
        return [
            'status'  => Request::query('status'),
            'channel' => Request::query('channel'),
            'from'    => Request::query('from'),
            'to'      => Request::query('to'),
            'q'       => mb_substr(Request::query('q'), 0, 80),
        ];
    }
}
