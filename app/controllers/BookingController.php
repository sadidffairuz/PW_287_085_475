<?php
class BookingController extends Controller
{
    public function store(): void
    {
        $this->requireCsrf();

        $package = Package::find((int) ($_POST['package_id'] ?? 0));
        if (!$package || !$package->isActive()) {
            $this->abort(404, 'Paket tidak ditemukan.');
        }

        $data   = Booking::sanitize($_POST);
        $errors = Booking::validate($data);
        $min    = (int) $package->get('min_pax');
        if (!isset($errors['pax']) && $data['pax'] < $min) {
            $errors['pax'] = "Minimal pemesanan paket ini $min {$package->unitLabel()}.";
        }

        $back = '/paket/' . $package->get('slug') . '#pesan';
        if ($errors) {
            $this->back($back, $errors, $data);
        }

        $booking = Booking::create($data + [
            'code'       => Booking::generateCode(),
            'package_id' => $package->id(),
            'total'      => $package->total($data['pax']),
            'status'     => 'baru',
        ]);
        $this->redirect('/booking/sukses/' . $booking->get('code'));
    }

    public function success(string $code): void
    {
        $booking = Booking::findByCode($code);
        if (!$booking) {
            $this->abort(404, 'Data pemesanan tidak ditemukan.');
        }
        $this->view('booking/success', [
            'title'   => 'Pemesanan diterima',
            'booking' => $booking,
            'package' => $booking->package(),
        ]);
    }
}
