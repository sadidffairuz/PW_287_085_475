<?php
class AdminArticleController extends AdminResourceController
{
    protected string $model    = Article::class;
    protected string $segment  = 'artikel';
    protected string $title    = 'Artikel';
    protected string $singular = 'Artikel';

    protected function prepare(array $data, ?Model $existing): array
    {
        $data['slug'] = Article::uniqueSlug($data['title'], $existing ? $existing->id() : 0);
        return $data;
    }
}
