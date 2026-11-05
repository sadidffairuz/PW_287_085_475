<?php
/** Pengaturan situs (satu dokumen key-value, bukan daftar record). */
class Setting
{
    public static function fields(): array
    {
        return [
            'site_name'  => ['label' => 'Nama situs', 'type' => 'text', 'required' => true],
            'tagline'    => ['label' => 'Tagline', 'type' => 'text', 'required' => true],
            'phone'      => ['label' => 'Telepon / WhatsApp CS', 'type' => 'text', 'required' => true],
            'wa_booking' => ['label' => 'WhatsApp booking', 'type' => 'text', 'required' => true, 'help' => 'Format 62812xxxx atau 0812xxxx.'],
            'email'      => ['label' => 'Email', 'type' => 'text'],
            'address'    => ['label' => 'Alamat', 'type' => 'text'],
            'hero_image' => ['label' => 'URL gambar utama beranda', 'type' => 'url'],
        ];
    }

    public static function all(): array
    {
        return Storage::read('settings');
    }

    public static function get(string $key, string $default = ''): string
    {
        $all = static::all();
        return isset($all[$key]) ? (string) $all[$key] : $default;
    }

    public static function save(array $data): void
    {
        Storage::write('settings', array_merge(static::all(), $data));
    }
}
