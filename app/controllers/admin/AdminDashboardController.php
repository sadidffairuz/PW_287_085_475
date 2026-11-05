<?php
class AdminDashboardController extends AdminController
{
    public function index(): void
    {
        $bookings = Booking::latest();
        $perPackage = [];
        $revenue = 0;
        foreach ($bookings as $booking) {
            if ($booking->get('status') === 'batal') {
                continue;
            }
            $name = $booking->package() ? $booking->package()->get('name') : 'Paket dihapus';
            $perPackage[$name] = ($perPackage[$name] ?? 0) + 1;
            if (in_array($booking->get('status'), ['dikonfirmasi', 'selesai'], true)) {
                $revenue += (int) $booking->get('total');
            }
        }
        arsort($perPackage);

        $this->adminView('admin/dashboard', [
            'title'      => 'Dashboard',
            'stats'      => [
                'packages' => count(Package::active()),
                'new'      => count(Booking::byStatus('baru')),
                'bookings' => count($bookings),
                'revenue'  => $revenue,
            ],
            'recent'     => array_slice($bookings, 0, 5),
            'perPackage' => array_slice($perPackage, 0, 6, true),
        ]);
    }
}
