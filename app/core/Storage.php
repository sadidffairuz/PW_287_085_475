<?php
/**
 * Storage: pengganti database. Data disimpan sebagai file JSON di storage/data/.
 * Jika file belum ada, otomatis disalin dari storage/seed/ (data dummy awal).
 */
class Storage
{
    public static function dataPath(string $name): string
    {
        return ROOT_PATH . "/storage/data/$name.json";
    }

    public static function seedPath(string $name): string
    {
        return ROOT_PATH . "/storage/seed/$name.json";
    }

    public static function read(string $name): array
    {
        $file = self::dataPath($name);
        if (!is_file($file)) {
            self::reset($name);
        }
        $data = json_decode((string) file_get_contents($file), true);
        return is_array($data) ? $data : [];
    }

    public static function write(string $name, array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        file_put_contents(self::dataPath($name), $json, LOCK_EX);
    }

    /** Kembalikan satu koleksi ke data dummy awal. */
    public static function reset(string $name): void
    {
        $seed = self::seedPath($name);
        $json = is_file($seed) ? (string) file_get_contents($seed) : '[]';
        file_put_contents(self::dataPath($name), $json, LOCK_EX);
    }

    public static function resetAll(): void
    {
        foreach (['packages', 'articles', 'gallery', 'bookings', 'messages', 'settings'] as $name) {
            self::reset($name);
        }
    }
}
