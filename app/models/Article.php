<?php
/** Artikel / blog wisata. */
class Article extends Model
{
    protected static string $collection = 'articles';

    public static function fields(): array
    {
        return [
            'title'        => ['label' => 'Judul', 'type' => 'text', 'required' => true],
            'excerpt'      => ['label' => 'Ringkasan', 'type' => 'textarea', 'required' => true, 'help' => 'Tampil di daftar artikel.'],
            'content'      => ['label' => 'Isi artikel', 'type' => 'textarea', 'required' => true, 'rows' => 10, 'help' => 'Pisahkan paragraf dengan satu baris kosong.'],
            'image'        => ['label' => 'URL gambar', 'type' => 'url'],
            'published_at' => ['label' => 'Tanggal terbit', 'type' => 'date', 'required' => true],
            'is_published' => ['label' => 'Terbitkan', 'type' => 'checkbox', 'default' => true],
        ];
    }

    public static function columns(): array
    {
        return ['title' => 'Judul', 'published_at' => 'Terbit', 'is_published' => 'Terbit?'];
    }

    public function paragraphs(): array
    {
        $parts = preg_split('/\R{2,}/', trim((string) $this->get('content')));
        return array_values(array_filter(array_map('trim', $parts ?: [])));
    }

    public function isPublished(): bool
    {
        return (bool) $this->get('is_published', false);
    }

    public static function published(?int $limit = null): array
    {
        $items = array_filter(static::all(), fn(Article $a) => $a->isPublished());
        usort($items, fn($a, $b) => strcmp((string) $b->get('published_at'), (string) $a->get('published_at')));
        return $limit ? array_slice($items, 0, $limit) : array_values($items);
    }

    public static function findBySlug(string $slug): ?Article
    {
        foreach (static::all() as $article) {
            if ($article->get('slug') === $slug) {
                return $article;
            }
        }
        return null;
    }

    public function toPublicArray(): array
    {
        return [
            'id'           => $this->id(),
            'slug'         => $this->get('slug'),
            'title'        => $this->get('title'),
            'excerpt'      => $this->get('excerpt'),
            'image'        => $this->get('image') ?: null,
            'published_at' => $this->get('published_at'),
            'url'          => url('/artikel/' . $this->get('slug')),
        ];
    }
}
