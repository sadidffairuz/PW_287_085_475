<?php
class GalleryController extends Controller
{
    public function index(): void
    {
        $this->view('gallery/index', ['title' => 'Galeri', 'items' => GalleryItem::latest()]);
    }
}
