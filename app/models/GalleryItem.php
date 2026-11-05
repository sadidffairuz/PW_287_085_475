<?php
/** Foto galeri. */
class GalleryItem extends Model
{
    protected static string $collection = 'gallery';

    public static function fields(): array
    {
        return [
            'title'    => ['label' => 'Judul foto', 'type' => 'text', 'required' => true],
            'category' => ['label' => 'Kategori', 'type' => 'select', 'options' => categories(), 'required' => true, 'default' => 'rafting'],
            'image'    => ['label' => 'URL gambar', 'type' => 'url', 'required' => true],
        ];
    }

    public static function columns(): array
    {
        return ['title' => 'Judul', 'category' => 'Kategori', 'created_at' => 'Ditambahkan'];
    }
}
