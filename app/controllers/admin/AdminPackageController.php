<?php
class AdminPackageController extends AdminResourceController
{
    protected string $model    = Package::class;
    protected string $segment  = 'paket';
    protected string $title    = 'Paket Wisata';
    protected string $singular = 'Paket';

    protected function prepare(array $data, ?Model $existing): array
    {
        $data['slug'] = Package::uniqueSlug($data['name'], $existing ? $existing->id() : 0);
        return $data;
    }
}
