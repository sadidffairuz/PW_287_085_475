<?php
class AdminMessageController extends AdminController
{
    public function index(): void
    {
        $this->adminView('admin/messages', ['title' => 'Pesan Masuk', 'messages' => Message::latest()]);
    }

    public function markRead(int $id): void
    {
        $this->requireCsrf();
        if ($message = Message::find($id)) {
            $message->update(['is_read' => true]);
        }
        $this->redirect('/admin/pesan');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();
        if ($message = Message::find($id)) {
            $message->delete();
            flash('success', 'Pesan dihapus.');
        }
        $this->redirect('/admin/pesan');
    }
}
