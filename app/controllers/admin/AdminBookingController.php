<?php
class AdminBookingController extends AdminController
{
    public function index(): void
    {
        $status = $_GET['status'] ?? '';
        $this->adminView('admin/bookings-index', [
            'title'    => 'Booking',
            'status'   => $status,
            'bookings' => Booking::byStatus($status),
        ]);
    }

    public function show(int $id): void
    {
        $booking = $this->findOrFail($id);
        $this->adminView('admin/bookings-show', [
            'title'   => 'Booking ' . $booking->get('code'),
            'booking' => $booking,
            'package' => $booking->package(),
        ]);
    }

    public function updateStatus(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->findOrFail($id);
        $status = $_POST['status'] ?? '';
        if (!isset(booking_statuses()[$status])) {
            $this->abort(422, 'Status tidak valid.');
        }
        $booking->update(['status' => $status]);
        flash('success', 'Status booking diperbarui menjadi ' . booking_statuses()[$status] . '.');
        $this->redirect("/admin/booking/$id");
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();
        $this->findOrFail($id)->delete();
        flash('success', 'Booking dihapus.');
        $this->redirect('/admin/booking');
    }

    private function findOrFail(int $id): Booking
    {
        $booking = Booking::find($id);
        if (!$booking) {
            $this->abort(404, 'Booking tidak ditemukan.');
        }
        return $booking;
    }
}
