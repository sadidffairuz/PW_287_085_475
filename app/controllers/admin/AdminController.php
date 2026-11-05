<?php
/** Dasar semua controller admin: wajib login. */
abstract class AdminController extends Controller
{
    public function __construct()
    {
        Auth::requireLogin();
    }

    protected function adminView(string $view, array $data = []): void
    {
        $this->view($view, $data + ['unread' => Message::unreadCount()], 'admin');
    }
}
