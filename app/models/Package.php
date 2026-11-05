<?php
/** Paket wisata (rafting, outbound, paintball, offroad). */
class Package extends Model
{
    protected static string $collection = 'packages';

    public static function fields(): array
    {
        return [
            'name'        => ['label' => 'Nama paket', 'type' => 'text', 'required' => true],
            'category'    => ['label' => 'Kategori', 'type' => 'select', 'options' => categories(), 'required' => true, 'default' => 'rafting'],
            'summary'     => ['label' => 'Ringkasan', 'type' => 'textarea', 'required' => true, 'help' => '1–2 kalimat untuk kartu paket.'],
            'price'       => ['label' => 'Harga normal (Rp)', 'type' => 'number', 'required' => true, 'min' => 1000],
            'promo_price' => ['label' => 'Harga promo (Rp)', 'type' => 'number', 'min' => 0, 'help' => 'Isi 0 jika tidak ada promo. Harus lebih kecil dari harga normal.'],
            'unit'        => ['label' => 'Satuan harga', 'type' => 'select', 'options' => ['orang' => 'per orang', 'jeep' => 'per jeep'], 'default' => 'orang'],
            'min_pax'     => ['label' => 'Minimal pemesanan', 'type' => 'number', 'required' => true, 'min' => 1, 'default' => 10, 'help' => 'Jumlah orang (atau jeep) minimal.'],
            'facilities'  => ['label' => 'Fasilitas', 'type' => 'lines', 'help' => 'Satu fasilitas per baris.'],
            'note'        => ['label' => 'Catatan', 'type' => 'text', 'help' => 'Opsional, misalnya info promo.'],
            'image'       => ['label' => 'URL gambar', 'type' => 'url', 'help' => 'Opsional. Jika kosong, tampil ikon kategori.'],
            'is_featured' => ['label' => 'Tampilkan di beranda', 'type' => 'checkbox'],
            'is_active'   => ['label' => 'Aktif (tampil di website)', 'type' => 'checkbox', 'default' => true],
        ];
    }

    public static function columns(): array
    {
        return ['name' => 'Paket', 'category' => 'Kategori', 'price' => 'Harga', 'min_pax' => 'Min.', 'is_active' => 'Aktif'];
    }

    // ---------- Method perilaku object ----------

    public function isActive(): bool
    {
        return (bool) $this->get('is_active', false);
    }

    public function hasPromo(): bool
    {
        $promo = (int) $this->get('promo_price', 0);
        return $promo > 0 && $promo < (int) $this->get('price', 0);
    }

    /** Harga yang benar-benar dibayar (promo jika ada). */
    public function currentPrice(): int
    {
        return $this->hasPromo() ? (int) $this->get('promo_price') : (int) $this->get('price', 0);
    }

    public function unitLabel(): string
    {
        return $this->get('unit') === 'jeep' ? 'jeep' : 'orang';
    }

    public function categoryLabel(): string
    {
        return categories()[$this->get('category')] ?? '-';
    }

    public function facilities(): array
    {
        $list = $this->get('facilities', []);
        return is_array($list) ? $list : [];
    }

    public function total(int $quantity): int
    {
        return $this->currentPrice() * max(0, $quantity);
    }

    public function display(string $key): string
    {
        if ($key === 'price') {
            return $this->hasPromo()
                ? rupiah($this->currentPrice()) . ' (promo)'
                : rupiah($this->currentPrice()) . ' / ' . $this->unitLabel();
        }
        return parent::display($key);
    }

    /** Bentuk array untuk API JSON. */
    public function toPublicArray(): array
    {
        return [
            'id'             => $this->id(),
            'slug'           => $this->get('slug'),
            'name'           => $this->get('name'),
            'category'       => $this->get('category'),
            'category_label' => $this->categoryLabel(),
            'summary'        => $this->get('summary'),
            'price'          => (int) $this->get('price'),
            'promo_price'    => (int) $this->get('promo_price'),
            'price_now'      => $this->currentPrice(),
            'has_promo'      => $this->hasPromo(),
            'unit'           => $this->unitLabel(),
            'min_pax'        => (int) $this->get('min_pax'),
            'facilities'     => $this->facilities(),
            'image'          => $this->get('image') ?: null,
            'url'            => url('/paket/' . $this->get('slug')),
        ];
    }

    // ---------- Query khusus ----------

    public static function active(): array
    {
        return array_values(array_filter(static::all(), fn(Package $p) => $p->isActive()));
    }

    public static function featured(int $limit = 4): array
    {
        $featured = array_filter(static::active(), fn(Package $p) => (bool) $p->get('is_featured'));
        return array_slice(array_values($featured), 0, $limit);
    }

    public static function findBySlug(string $slug): ?Package
    {
        foreach (static::all() as $package) {
            if ($package->get('slug') === $slug) {
                return $package;
            }
        }
        return null;
    }

    public static function validate(array $data): array
    {
        $errors = parent::validate($data);
        if (!isset($errors['promo_price']) && (int) ($data['promo_price'] ?? 0) > 0
            && (int) $data['promo_price'] >= (int) ($data['price'] ?? 0)) {
            $errors['promo_price'] = 'Harga promo harus lebih kecil dari harga normal.';
        }
        return $errors;
    }
}
