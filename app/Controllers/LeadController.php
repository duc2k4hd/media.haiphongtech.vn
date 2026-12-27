<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Lead;
use App\Models\Stat;
use App\Services\LeadNotificationService;
use Core\Controller;
use Core\Csrf;
use Core\Request;
use Core\Session;

defined('HPT_APP') or exit;

/** API AJAX: cấp CSRF token, nhận form báo giá 24h / Trợ lý HPT, đếm lượt xem. */
final class LeadController extends Controller
{
    private const MAX_PER_WINDOW = 5;

    public function token(): void
    {
        $this->json(['token' => Csrf::token()]);
    }

    public function store(): void
    {
        $input = Request::all();

        // Honeypot: bot thường điền mọi ô. Trả thành công giả để bot không thử lại.
        if (trim((string) (is_string($input['website'] ?? null) ? $input['website'] : '')) !== '') {
            $this->json(['ok' => true, 'message' => lang('lead.success')]);
            return;
        }

        $channel = is_string($input['source_channel'] ?? null) ? $input['source_channel'] : 'form';
        ['data' => $data, 'errors' => $errors] = $this->validate($input, [
            'full_name'        => ['rules' => ($channel === 'assistant' ? '' : 'required|') . 'min:2|max:160', 'label' => lang('field.name')],
            'phone'            => ['rules' => 'required|phone|max:30', 'label' => lang('field.phone')],
            'email'            => ['rules' => 'email|max:190', 'label' => 'Email'],
            'company'          => ['rules' => 'max:190', 'label' => lang('field.company')],
            'service_interest' => ['rules' => 'max:190', 'label' => lang('field.interest')],
            'product_code'     => ['rules' => 'max:190', 'label' => lang('field.code')],
            'message'          => ['rules' => 'max:2000', 'label' => lang('field.message')],
            'source_page'      => ['rules' => 'max:255', 'label' => 'source'],
            'source_channel'   => ['rules' => 'in:form,assistant,video_cta', 'label' => 'channel'],
        ]);

        if ($errors !== []) {
            $this->json(['ok' => false, 'errors' => $errors], 422);
            return;
        }
        if (Lead::recentFromIp(Request::ip()) >= self::MAX_PER_WINDOW) {
            $this->json(['ok' => false, 'message' => lang('lead.too_many')], 429);
            return;
        }

        $data['full_name'] = $data['full_name'] !== '' ? $data['full_name'] : lang('lead.assistant_name');
        $data['source_channel'] = $data['source_channel'] !== '' ? $data['source_channel'] : 'form';
        foreach (['email', 'company', 'service_interest', 'product_code', 'message', 'source_page'] as $field) {
            $data[$field] = $data[$field] !== '' ? $data[$field] : null;
        }
        $data['ip_address'] = Request::ip();
        $data['locale'] = locale();
        $data['status'] = 'new';
        Lead::create($data);

        (new LeadNotificationService())->dispatch($data);
        $this->json(['ok' => true, 'message' => lang('lead.success')]);
    }

    /** Đếm lượt xem video / giải pháp, mỗi phiên một lần cho mỗi mục. */
    public function recordView(): void
    {
        $type = Request::input('type');
        $id = (int) Request::input('id');
        if (!in_array($type, ['video', 'solution', 'post'], true) || $id <= 0) {
            $this->json(['ok' => false], 422);
            return;
        }
        $seen = (array) Session::get('seen', []);
        $key = $type . ':' . $id;
        if (!isset($seen[$key]) && count($seen) < 200 && Stat::addView($type, $id)) {
            $seen[$key] = true;
            Session::put('seen', $seen);
        }
        $this->json(['ok' => true]);
    }
}
