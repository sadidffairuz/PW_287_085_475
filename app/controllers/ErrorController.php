<?php
class ErrorController extends Controller
{
    public function notFound(): void
    {
        $this->abort(404, 'Halaman yang kamu cari tidak ditemukan.');
    }
}
