<?php
/**
 * Model dasar (Week 6: OOP, Week 7: MVC).
 *
 * - $attributes bersifat private  -> ENCAPSULATION: data hanya bisa diakses lewat method.
 * - __construct()                 -> CONSTRUCTOR mengisi data object.
 * - Subclass (Package, Article, ...) mewarisi CRUD dan menambah method sendiri.
 * - fields() mendeskripsikan form & validasi, jadi halaman admin dibuat otomatis.
 */
abstract class Model
{
    protected static string $collection = '';

    private array $attributes;

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    // ---------- Akses data ----------

    public function get(string $key, $default = null)
    {
        return $this->attributes[$key] ?? $default;
    }

    public function __get(string $key)
    {
        return $this->get($key);
    }

    public function __isset(string $key): bool
    {
        return isset($this->attributes[$key]);
    }

    public function id(): int
    {
        return (int) $this->get('id', 0);
    }

    public function toArray(): array
    {
        return $this->attributes;
    }

    // ---------- Skema (dioverride subclass) ----------

    public static function fields(): array
    {
        return [];
    }

    public static function columns(): array
    {
        return ['id' => 'ID'];
    }

    public static function defaults(): array
    {
        $defaults = [];
        foreach (static::fields() as $name => $field) {
            $type = $field['type'] ?? 'text';
            $fallback = $type === 'checkbox' ? false : ($type === 'lines' ? [] : '');
            $defaults[$name] = $field['default'] ?? $fallback;
        }
        return $defaults;
    }

    // ---------- Query ----------

    /** @return static[] */
    public static function all(): array
    {
        return array_map(fn(array $row) => new static($row), Storage::read(static::$collection));
    }

    public static function find(int $id): ?static
    {
        foreach (static::all() as $item) {
            if ($item->id() === $id) {
                return $item;
            }
        }
        return null;
    }

    public static function count(): int
    {
        return count(Storage::read(static::$collection));
    }

    /** Urutkan dari yang terbaru (berdasarkan id). */
    public static function latest(?int $limit = null): array
    {
        $items = static::all();
        usort($items, fn($a, $b) => $b->id() <=> $a->id());
        return $limit ? array_slice($items, 0, $limit) : $items;
    }

    // ---------- Simpan / ubah / hapus ----------

    public static function create(array $data): static
    {
        $rows = Storage::read(static::$collection);
        $maxId = 0;
        foreach ($rows as $row) {
            $maxId = max($maxId, (int) ($row['id'] ?? 0));
        }
        $data['id'] = $maxId + 1;
        $data['created_at'] = date('c');
        $rows[] = $data;
        Storage::write(static::$collection, $rows);
        return new static($data);
    }

    public function update(array $data): void
    {
        $rows = Storage::read(static::$collection);
        foreach ($rows as $i => $row) {
            if ((int) ($row['id'] ?? 0) === $this->id()) {
                $rows[$i] = array_merge($row, $data, ['id' => $this->id(), 'updated_at' => date('c')]);
                $this->attributes = $rows[$i];
                break;
            }
        }
        Storage::write(static::$collection, $rows);
    }

    public function delete(): void
    {
        $rows = array_filter(
            Storage::read(static::$collection),
            fn(array $row) => (int) ($row['id'] ?? 0) !== $this->id()
        );
        Storage::write(static::$collection, array_values($rows));
    }

    // ---------- Sanitasi & validasi berdasarkan fields() ----------

    public static function sanitize(array $input): array
    {
        $clean = [];
        foreach (static::fields() as $name => $field) {
            $raw = $input[$name] ?? null;
            switch ($field['type'] ?? 'text') {
                case 'number':
                    $clean[$name] = (int) $raw;
                    break;
                case 'checkbox':
                    $clean[$name] = !empty($raw);
                    break;
                case 'lines':
                    $lines = preg_split('/\R/', (string) $raw) ?: [];
                    $clean[$name] = array_values(array_filter(array_map('trim', $lines), 'strlen'));
                    break;
                default:
                    $clean[$name] = trim((string) $raw);
            }
        }
        return $clean;
    }

    /** @return array<string,string> pesan error per field (kosong jika valid) */
    public static function validate(array $data): array
    {
        $errors = [];
        foreach (static::fields() as $name => $field) {
            $type  = $field['type'] ?? 'text';
            $value = $data[$name] ?? null;
            $label = $field['label'] ?? $name;

            if (!empty($field['required']) && ($value === '' || $value === [] || $value === null)) {
                $errors[$name] = "$label wajib diisi.";
                continue;
            }
            if ($type === 'number' && isset($field['min'])) {
                $mustCheck = !empty($field['required']) || (int) $value > 0;
                if ($mustCheck && (int) $value < $field['min']) {
                    $errors[$name] = "$label minimal {$field['min']}.";
                }
            }
            if ($type === 'select' && $value !== '' && !isset($field['options'][$value])) {
                $errors[$name] = "$label tidak valid.";
            }
            if ($type === 'url' && $value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
                $errors[$name] = "$label harus berupa URL lengkap (https://...).";
            }
            if ($type === 'date' && $value !== '' && !strtotime((string) $value)) {
                $errors[$name] = "$label bukan tanggal yang valid.";
            }
        }
        return $errors;
    }

    /** Teks yang ditampilkan di tabel admin. */
    public function display(string $key): string
    {
        $value = $this->get($key);
        $type = static::fields()[$key]['type'] ?? 'text';
        if ($type === 'checkbox') {
            return $value ? 'Ya' : 'Tidak';
        }
        if ($type === 'select' && isset(static::fields()[$key]['options'][$value])) {
            return static::fields()[$key]['options'][$value];
        }
        if ($type === 'date' || $key === 'created_at') {
            return format_tanggal($value);
        }
        return is_array($value) ? implode(', ', $value) : (string) $value;
    }

    /** Buat slug unik dari teks, abaikan record dengan id tertentu (saat edit). */
    public static function uniqueSlug(string $text, int $ignoreId = 0): string
    {
        $base = slugify($text);
        $slug = $base;
        $n = 2;
        $taken = fn(string $s) => count(array_filter(
            static::all(),
            fn($item) => $item->get('slug') === $s && $item->id() !== $ignoreId
        )) > 0;
        while ($taken($slug)) {
            $slug = $base . '-' . $n++;
        }
        return $slug;
    }
}
