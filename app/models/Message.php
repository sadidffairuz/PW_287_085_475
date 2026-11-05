<?php
/** Pesan dari formulir kontak. */
class Message extends Model
{
    protected static string $collection = 'messages';

    public static function fields(): array
    {
        return [
            'name'    => ['label' => 'Nama', 'type' => 'text', 'required' => true],
            'email'   => ['label' => 'Email', 'type' => 'text', 'required' => true],
            'message' => ['label' => 'Pesan', 'type' => 'textarea', 'required' => true],
        ];
    }

    public static function validate(array $data): array
    {
        $errors = parent::validate($data);
        if (!isset($errors['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (!isset($errors['message']) && strlen($data['message']) < 10) {
            $errors['message'] = 'Pesan minimal 10 karakter.';
        }
        return $errors;
    }

    public function isRead(): bool
    {
        return (bool) $this->get('is_read', false);
    }

    public static function unreadCount(): int
    {
        return count(array_filter(static::all(), fn(Message $m) => !$m->isRead()));
    }
}
