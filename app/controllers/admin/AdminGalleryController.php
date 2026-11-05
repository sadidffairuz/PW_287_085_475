<?php
class AdminGalleryController extends AdminResourceController
{
    protected string $model    = GalleryItem::class;
    protected string $segment  = 'galeri';
    protected string $title    = 'Galeri';
    protected string $singular = 'Foto';
}
