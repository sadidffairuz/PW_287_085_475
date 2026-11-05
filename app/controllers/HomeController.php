<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title'    => '',
            'featured' => Package::featured(4),
            'articles' => Article::published(3),
        ]);
    }
}
