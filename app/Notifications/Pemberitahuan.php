<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Notifikasi di dalam aplikasi. Disimpan di tabel notifications bawaan Laravel.
 */
class Pemberitahuan extends Notification
{
    public function __construct(
        public string $judul,
        public string $isi,
        public string $url,
        public string $jenis = 'info',
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['judul' => $this->judul, 'isi' => $this->isi, 'url' => $this->url, 'jenis' => $this->jenis];
    }
}
