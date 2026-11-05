<?php
class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/admin');
        }
        $this->view('admin/login', ['title' => 'Masuk Admin', 'error' => flash('error')], 'auth');
    }

    public function login(): void
    {
        $this->requireCsrf();

        $max  = (int) config('max_login_attempts', 5);
        $lock = (int) config('lockout_seconds', 60);
        if (($_SESSION['lock_until'] ?? 0) > time()) {
            flash('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . ($_SESSION['lock_until'] - time()) . ' detik.');
            $this->redirect('/admin/login');
        }

        if (Auth::attempt(trim($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))) {
            $this->redirect('/admin');
        }

        $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;
        if ($_SESSION['attempts'] >= $max) {
            $_SESSION['attempts'] = 0;
            $_SESSION['lock_until'] = time() + $lock;
        }
        flash('error', 'Username atau password salah.');
        $this->redirect('/admin/login');
    }

    public function logout(): void
    {
        $this->requireCsrf();
        Auth::logout();
        $this->redirect('/admin/login');
    }
}
