<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

final class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        $salt = (string) config('app.key', 'rakama-seed');

        $messages = [
            [
                'name' => 'Raka Pradana',
                'email' => 'raka.pradana@example.org',
                'subject' => 'Penjajakan Kerja Sama Pengelolaan Gedung Konvensi',
                'message' => 'Selamat siang tim RAKAMA. Kami ingin mengajukan permintaan jadwal audiensi terkait peluang kerja sama penyelenggaraan seminar nasional di Puri Konvensi Hall pada kuartal mendatang.',
                'status' => ContactMessage::STATUS_UNREAD,
                'admin_note' => null,
                'days_ago' => 1,
            ],
            [
                'name' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@example.org',
                'subject' => 'Pertanyaan Layanan Katering Institusi',
                'message' => 'Mohon informasi mengenai paket katering harian dan prosedur pemesanan resmi untuk kegiatan pelatihan staf selama lima hari kerja.',
                'status' => ContactMessage::STATUS_UNREAD,
                'admin_note' => null,
                'days_ago' => 3,
            ],
            [
                'name' => 'Bima Santoso',
                'email' => 'bima.santoso@example.org',
                'subject' => 'Permintaan Dokumen Profil Perusahaan Terbaru',
                'message' => 'Kami memerlukan dokumen profil perusahaan versi terbaru untuk keperluan verifikasi administrasi calon mitra pemasok perangkat ramah lingkungan.',
                'status' => ContactMessage::STATUS_READ,
                'admin_note' => 'Sudah dikirimkan tautan dokumen PDF company profile via surel balasan.',
                'days_ago' => 8,
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahmawati@example.org',
                'subject' => 'Ucapan Terima Kasih Atas Layanan Penginapan',
                'message' => 'Terima kasih atas keramahan dan ketepatan layanan tim Arka Stay Residence selama kunjungan rombongan kami minggu lalu. Fasilitas bersih dan nyaman.',
                'status' => ContactMessage::STATUS_ARCHIVED,
                'admin_note' => 'Diarsipkan dan diteruskan ke manajer unit Arka Stay sebagai apresiasi.',
                'days_ago' => 19,
            ],
        ];

        foreach ($messages as $idx => $item) {
            $daysAgo = $item['days_ago'];
            $ipHash = hash('sha256', $salt.'|contact-seed|'.$idx);
            $createdAt = now()->subDays($daysAgo);

            ContactMessage::query()->updateOrCreate(
                [
                    'email' => $item['email'],
                    'subject' => $item['subject'],
                ],
                [
                    'name' => $item['name'],
                    'message' => $item['message'],
                    'ip_hash' => $ipHash,
                    'status' => $item['status'],
                    'admin_note' => $item['admin_note'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );
        }
    }
}
