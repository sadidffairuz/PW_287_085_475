<?php
/**
 * CRUD generik. Subclass hanya perlu menyebut model, segmen URL, dan judul.
 * Form dan tabel dibuat otomatis dari Model::fields() dan Model::columns().
 */
abstract class AdminResourceController extends AdminController
{
    protected string $model;
    protected string $segment;
    protected string $title;
    protected string $singular;

    public function index(): void
    {
        $model = $this->model;
        $this->adminView('admin/resource/index', $this->meta() + [
            'title' => $this->title,
            'items' => $model::latest(),
            'columns' => $model::columns(),
        ]);
    }

    public function create(): void
    {
        $model = $this->model;
        $old = take_session('old');
        $this->adminView('admin/resource/form', $this->meta() + [
            'title'  => 'Tambah ' . $this->singular,
            'action' => "/admin/{$this->segment}",
            'fields' => $model::fields(),
            'values' => $old ?: $model::defaults(),
            'errors' => take_session('errors'),
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();
        $model  = $this->model;
        $data   = $model::sanitize($_POST);
        $errors = $model::validate($data);
        if ($errors) {
            $this->back("/admin/{$this->segment}/baru", $errors, $data);
        }
        $model::create($this->prepare($data, null));
        flash('success', "{$this->singular} berhasil ditambahkan.");
        $this->redirect("/admin/{$this->segment}");
    }

    public function edit(int $id): void
    {
        $model = $this->model;
        $item = $this->findOrFail($id);
        $old = take_session('old');
        $this->adminView('admin/resource/form', $this->meta() + [
            'title'  => 'Ubah ' . $this->singular,
            'action' => "/admin/{$this->segment}/$id",
            'fields' => $model::fields(),
            'values' => $old ?: $item->toArray(),
            'errors' => take_session('errors'),
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();
        $model = $this->model;
        $item  = $this->findOrFail($id);
        $data  = $model::sanitize($_POST);
        $errors = $model::validate($data);
        if ($errors) {
            $this->back("/admin/{$this->segment}/$id/ubah", $errors, $data);
        }
        $item->update($this->prepare($data, $item));
        flash('success', "{$this->singular} berhasil diperbarui.");
        $this->redirect("/admin/{$this->segment}");
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();
        $this->findOrFail($id)->delete();
        flash('success', "{$this->singular} dihapus.");
        $this->redirect("/admin/{$this->segment}");
    }

    /** Hook untuk menambah data sebelum disimpan (misalnya slug). */
    protected function prepare(array $data, ?Model $existing): array
    {
        return $data;
    }

    private function findOrFail(int $id): Model
    {
        $model = $this->model;
        $item = $model::find($id);
        if (!$item) {
            $this->abort(404, 'Data tidak ditemukan.');
        }
        return $item;
    }

    private function meta(): array
    {
        return ['segment' => $this->segment, 'resourceTitle' => $this->title, 'singular' => $this->singular];
    }
}
