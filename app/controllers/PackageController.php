<?php
class PackageController extends Controller
{
    /** Daftar paket: datanya diambil di browser lewat fetch() ke /api/packages. */
    public function index(): void
    {
        $this->view('packages/index', [
            'title'       => 'Paket Wisata',
            'description' => 'Paket rafting, outbound, paintball, dan offroad di Kota Batu.',
        ]);
    }

    public function show(string $slug): void
    {
        $package = Package::findBySlug($slug);
        if (!$package || !$package->isActive()) {
            $this->abort(404, 'Paket yang kamu cari tidak ditemukan.');
        }
        $this->view('packages/show', [
            'title'       => $package->get('name'),
            'description' => $package->get('summary'),
            'package'     => $package,
            'errors'      => take_session('errors'),
            'values'      => take_session('old'),
        ]);
    }
}
