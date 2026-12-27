<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Redirect;
use Core\Model;
use Core\Request;
use RuntimeException;

defined('HPT_APP') or exit;

/** Luồng CRUD dùng chung cho Video, Giải pháp, Hãng và Đánh giá. */
abstract class ResourceController extends AdminController
{
    protected const PER_PAGE = 20;

    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** Tên thư mục view & đường dẫn: videos, solutions... */
    abstract protected function slug(): string;

    abstract protected function title(): string;

    /** @return list<string> Cột được tìm kiếm. */
    abstract protected function searchColumns(): array;

    /** @return array<string, array{rules: string, label: string}> */
    abstract protected function rules(): array;

    /**
     * Chuyển dữ liệu form thành dữ liệu lưu CSDL.
     *
     * @param array<string, string> $data
     * @param array<string, mixed>|null $existing
     * @return array<string, mixed>
     * @throws RuntimeException khi dữ liệu không hợp lệ
     */
    abstract protected function transform(array $data, ?array $existing): array;

    /** Dữ liệu phụ cho form (danh sách hãng...). @return array<string, mixed> */
    protected function formData(): array
    {
        return [];
    }

    /** Dữ liệu phụ cho danh sách. @param list<array<string, mixed>> $rows @return array<string, mixed> */
    protected function indexData(array $rows): array
    {
        return [];
    }

    /** Chip lọc nhanh của trang danh sách. @return array<string, array{0: string, 1: string}> khóa => [nhãn, điều kiện SQL] */
    protected function chips(): array
    {
        return ['draft' => ['Bản nháp', "status = 'draft'"]];
    }

    /** Phạm vi cố định của danh sách (ví dụ một hãng). @return array{0: string, 1: array<string, mixed>, 2: array<string, string>} điều kiện, tham số, query giữ lại trên URL */
    protected function scope(): array
    {
        return ['1', [], []];
    }

    public function index(): void
    {
        $model = $this->model();
        $query = mb_substr(Request::query('q'), 0, 80);
        [$scope, $scopeParams, $keep] = $this->scope();
        $where = $scope;
        $params = $scopeParams;
        if ($query !== '') {
            $like = '%' . addcslashes($query, '%_\\') . '%';
            $parts = [];
            foreach ($this->searchColumns() as $index => $column) {
                $parts[] = "{$column} LIKE :q{$index}";
                $params["q{$index}"] = $like;
            }
            $where .= ' AND (' . implode(' OR ', $parts) . ')';
        }
        $chips = $this->chips();
        $current = Request::query('f');
        $current = isset($chips[$current]) ? $current : '';
        if ($current !== '') {
            $where .= ' AND ' . $chips[$current][1];
        }
        $counts = $model::counts(array_map(static fn (array $chip): string => $chip[1], $chips), $scope, $scopeParams);
        $result = $model::paginate((int) Request::query('page', '1'), static::PER_PAGE, $where, $params);
        $this->admin($this->slug() . '/index', [
            'title'    => $this->title(),
            'resource' => $this->slug(),
            'result'   => $result,
            'query'    => $query,
            'chips'    => $chips,
            'counts'   => $counts,
            'current'  => $current,
            'keep'     => $keep,
        ] + $this->indexData($result['rows']));
    }

    public function create(): void
    {
        $this->form(null, []);
    }

    public function edit(int $id): void
    {
        $this->form($this->model()::find($id) ?? $this->notFound(), []);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(int $id): void
    {
        $this->save($this->model()::find($id) ?? $this->notFound());
    }

    public function toggle(int $id): void
    {
        $model = $this->model();
        $row = $model::find($id) ?? $this->notFound();
        $status = $row['status'] === 'published' ? 'draft' : 'published';
        $model::update($id, ['status' => $status]);
        $this->changed('toggle', $this->slug(), $id, $status);
        $this->respond(
            $status === 'published' ? 'Đã hiển thị ngoài website.' : 'Đã chuyển sang bản nháp.',
            '/admin/' . $this->slug(),
            true,
            ['active' => $status === 'published']
        );
    }

    public function destroy(int $id): void
    {
        $model = $this->model();
        $model::find($id) ?? $this->notFound();
        $model::delete($id);
        $this->changed('delete', $this->slug(), $id);
        $this->respond('Đã xóa.', '/admin/' . $this->slug());
    }

    /**
     * @param array<string, mixed>|null $existing
     * @param array<string, string> $errors
     */
    private function form(?array $existing, array $errors, int $status = 200): void
    {
        $this->admin($this->slug() . '/form', [
            'title'    => ($existing === null ? 'Thêm ' : 'Sửa ') . mb_strtolower($this->title()),
            'resource' => $this->slug(),
            'row'      => $existing,
            'errors'   => $errors,
            'old'      => $errors === [] ? [] : Request::all(),
        ] + $this->formData(), $status);
    }

    /** Đổi slug thì ghi chuyển hướng 301 từ URL cũ sang URL mới cho cả 4 ngôn ngữ. */
    private function rememberMovedUrls(array $old, array $record): void
    {
        $page = ['posts' => 'post', 'videos' => 'video', 'solutions' => 'solution', 'brands' => 'brand'][$this->slug()] ?? null;
        if ($page === null) {
            return;
        }
        $new = $record + $old;
        foreach (locales() as $code) {
            Redirect::record(page_path($page, item_slug($old, $code), $code), page_path($page, item_slug($new, $code), $code));
        }
    }

    /** @param array<string, mixed>|null $existing */
    private function save(?array $existing): void
    {
        ['data' => $data, 'errors' => $errors] = $this->validate(Request::all(), $this->rules());
        if ($errors === []) {
            try {
                $record = $this->transform($data, $existing);
                $model = $this->model();
                if ($existing === null) {
                    $id = $model::create($record);
                    $this->changed('create', $this->slug(), $id);
                } else {
                    $id = (int) $existing['id'];
                    $model::update($id, $record);
                    $this->rememberMovedUrls($existing, $record);
                    $this->changed('update', $this->slug(), $id);
                }
                $this->respond('Đã lưu thành công.', '/admin/' . $this->slug() . "/{$id}/edit");
                return;
            } catch (RuntimeException $exception) {
                if ($exception instanceof \PDOException) {
                    throw $exception;
                }
                $errors['_form'] = $exception->getMessage();
            }
        }
        $this->form($existing, $errors, 422);
    }
}
