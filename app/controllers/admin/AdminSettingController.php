<?php
class AdminSettingController extends AdminController
{
    public function edit(): void
    {
        $this->adminView('admin/settings', [
            'title'  => 'Pengaturan',
            'fields' => Setting::fields(),
            'values' => take_session('old') ?: Setting::all(),
            'errors' => take_session('errors'),
        ]);
    }

    public function update(): void
    {
        $this->requireCsrf();
        $data = [];
        $errors = [];
        foreach (Setting::fields() as $name => $field) {
            $data[$name] = trim((string) ($_POST[$name] ?? ''));
            if (!empty($field['required']) && $data[$name] === '') {
                $errors[$name] = $field['label'] . ' wajib diisi.';
            } elseif (($field['type'] ?? '') === 'url' && $data[$name] !== '' && !filter_var($data[$name], FILTER_VALIDATE_URL)) {
                $errors[$name] = $field['label'] . ' harus berupa URL lengkap.';
            }
        }
        if ($errors) {
            $this->back('/admin/pengaturan', $errors, $data);
        }
        Setting::save($data);
        flash('success', 'Pengaturan disimpan.');
        $this->redirect('/admin/pengaturan');
    }

    /** Kembalikan semua data ke data dummy awal. */
    public function reset(): void
    {
        $this->requireCsrf();
        Storage::resetAll();
        flash('success', 'Semua data dikembalikan ke data dummy awal.');
        $this->redirect('/admin/pengaturan');
    }
}
