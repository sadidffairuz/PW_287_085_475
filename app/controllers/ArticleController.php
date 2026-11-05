<?php
class ArticleController extends Controller
{
    public function index(): void
    {
        $this->view('articles/index', ['title' => 'Artikel', 'articles' => Article::published()]);
    }

    public function show(string $slug): void
    {
        $article = Article::findBySlug($slug);
        if (!$article || !$article->isPublished()) {
            $this->abort(404, 'Artikel tidak ditemukan.');
        }
        $this->view('articles/show', [
            'title'       => $article->get('title'),
            'description' => $article->get('excerpt'),
            'article'     => $article,
            'others'      => array_slice(array_filter(Article::published(4), fn($a) => $a->id() !== $article->id()), 0, 3),
        ]);
    }
}
