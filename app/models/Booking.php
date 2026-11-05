<?php
/** Pemesanan paket oleh pengunjung. */
class Booking extends Model
{
    protected static string $collection = 'bookings';

    /** Field yang diisi pengunjung (package_id, status, total diatur oleh sistem). */
    public static function fields(): array
    {
        return [
            'name'  => ['label' => 'Nama', 'type' => 'text', 'required' => true],
            'phone' => ['label' => 'Nomor WhatsApp', 'type' => 'text', 'required' => true],
            'email' => ['label' => 'Email', 'type' => 'text'],
            'date'  => ['label' => 'Tanggal kegiatan', 'type' => 'date', 'required' => true],
            'pax'   => ['label' => 'Jumlah', 'type' => 'number', 'required' => true, 'min' => 1],
            'note'  => ['label' => 'Catatan', 'type' => 'textarea'],
        ];
    }

    public static function validate(array $data): array
    {
        $errors = parent::validate($data);
        if (!isset($errors['name']) && strlen($data['name']) < 3) {
            $errors['name'] = 'Nama minimal 3 karakter.';
        }
        if (!isset($errors['phone']) && !preg_match('/^\+?[0-9\s\-]{8,18}$/', $data['phone'])) {
            $errors['phone'] = 'Nomor WhatsApp tidak valid (8–15 digit).';
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (!isset($errors['date']) && strtotime($data['date']) < strtotime('today')) {
            $errors['date'] = 'Tanggal tidak boleh sebelum hari ini.';
        }
        return $errors;
    }

    public function package(): ?Package
    {
        return Package::find((int) $this->get('package_id'));
    }

    public function statusLabel(): string
    {
        return booking_statuses()[$this->get('status')] ?? '-';
    }

    public static function generateCode(): string
    {
        return 'BR-' . strtoupper(bin2hex(random_bytes(3)));
    }

    public static function findByCode(string $code): ?Booking
    {
        foreach (static::all() as $booking) {
            if ($booking->get('code') === $code) {
                return $booking;
            }
        }
        return null;
    }

    public static function byStatus(?string $status): array
    {
        $items = static::latest();
        if ($status && isset(booking_statuses()[$status])) {
            $items = array_values(array_filter($items, fn(Booking $b) => $b->get('status') === $status));
        }
        return $items;
    }
}
