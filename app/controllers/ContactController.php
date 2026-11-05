<?php
class ContactController extends Controller
{
    public function index(): void
    {
        $this->view('contact/index', [
            'title'  => 'Kontak',
            'errors' => take_session('errors'),
            'values' => take_session('old'),
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();
        $data   = Message::sanitize($_POST);
        $errors = Message::validate($data);
        if ($errors) {
            $this->back('/kontak#form', $errors, $data);
        }
        Message::create($data + ['is_read' => false]);
        flash('success', 'Pesan terkirim. Tim kami akan menghubungi kamu secepatnya.');
        $this->redirect('/kontak');
    }
}
