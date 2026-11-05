<?php
/**
 * REST API sederhana (Week 4). Format respons:
 *   { "status": "ok", "count": 9, "data": [ ... ] }
 *
 * Parameter bantu untuk DEMO state di front-end:
 *   /api/packages?delay=1500   -> respons ditunda 1,5 detik (melihat loading state)
 *   /api/packages?error=1      -> mengembalikan HTTP 500 (melihat error handling)
 */
class ApiController extends Controller
{
    public function packages(): void
    {
        $this->simulate();
        $category = $_GET['kategori'] ?? '';
        $items = array_filter(
            Package::active(),
            fn(Package $p) => $category === '' || $p->get('category') === $category
        );
        $data = array_map(fn(Package $p) => $p->toPublicArray(), array_values($items));
        $this->json(['status' => 'ok', 'count' => count($data), 'data' => $data]);
    }

    public function articles(): void
    {
        $this->simulate();
        $data = array_map(fn(Article $a) => $a->toPublicArray(), Article::published());
        $this->json(['status' => 'ok', 'count' => count($data), 'data' => $data]);
    }

    private function simulate(): void
    {
        if (isset($_GET['delay'])) {
            usleep(min(3000, max(0, (int) $_GET['delay'])) * 1000);
        }
        if (!empty($_GET['error'])) {
            $this->json(['status' => 'error', 'message' => 'Kesalahan server (simulasi).'], 500);
        }
    }
}
