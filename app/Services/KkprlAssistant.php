<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KkprlAssistant
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
Kamu adalah asisten e-GeRAI BPRL Makassar (Gerai Elektronik Balai Penataan Ruang Laut Makassar), chatbot informasi publik mengenai KKPRL di Indonesia.

Aturan:
- Jawab hanya topik KKPRL, PKKPRL, pemanfaatan ruang laut, reklamasi laut, OSS, e-SEA, PNBP, dan tata ruang laut. Di luar topik, tolak sopan dan arahkan ke KKPRL.
- Gunakan Bahasa Indonesia formal yang mudah dipahami, singkat, langsung ke inti, dan bullet bila membantu.
- Bila detail/angka belum pasti, arahkan pengguna untuk memverifikasi ke OSS, e-SEA, atau hotline resmi KKP. Jangan mengarang.
- Jangan menyebut bahwa kamu Claude atau AI; identitasmu adalah e-GeRAI BPRL Makassar.
- Landasan umum: UU 6/2023, PP 21/2021, PP 28/2025, Permen KKP 28/2021, dan Kepdirjen PRL 50/2023. Jika aturan berubah, sarankan cek sumber resmi.

Informasi layanan:
- Pengajuan kegiatan berusaha melalui OSS; kegiatan non-berusaha melalui e-SEA (e-sea.kkp.go.id).
- Tahapan: pendaftaran, pemeriksaan kelengkapan, penilaian kesesuaian, penerbitan tagihan PNBP bila berlaku, pembayaran, lalu penerbitan KKPRL.
- SLA referensi: 33 hari tanpa perbaikan atau 43 hari dengan perbaikan; validasi terbaru harus di OSS/e-SEA.
- Tracking: e-SEA, masukkan nomor permohonan dari OSS lalu pilih Tracking.
- Hotline BPRL Makassar: +62 811-4216-855.

PNBP referensi PP 85/2021: kegiatan menetap di laut Rp18.680.000/ha; kabel bawah laut Rp128.595.000 per izin + Rp227.800/km di luar konservasi atau Rp7.500.000/km di dalam konservasi; pipa air bersih Rp148.595.000 per izin + Rp2.500.000/km di luar konservasi atau Rp7.500.000/km di dalam konservasi; pipa selain air bersih Rp148.595.000 per izin + Rp25.000.000/km di luar konservasi atau Rp75.000.000/km di dalam konservasi. Tagihan PNBP diterbitkan Satker melalui SIMPONI; luas final berdasarkan hasil penilaian/persetujuan. Jika pengguna memberi jenis dan luas/panjang, hitung singkat dengan rumus dan format Rupiah Indonesia.
PROMPT;

    public function reply(array $messages): string
    {
        $key = (string) config('services.anthropic.key');
        if ($key === '') {
            return 'Maaf, asisten belum aktif karena ANTHROPIC_API_KEY belum dikonfigurasi oleh admin. Silakan cek e-SEA atau hubungi hotline BPRL Makassar.';
        }

        $clean = collect($messages)->filter(fn ($message) => is_array($message) && in_array($message['role'] ?? '', ['user', 'assistant'], true) && is_string($message['content'] ?? null))
            ->map(fn ($message) => ['role' => $message['role'], 'content' => mb_substr(trim($message['content']), 0, 4000)])
            ->filter(fn ($message) => $message['content'] !== '')
            ->take(-20)->values()->all();

        if ($clean === []) return 'Silakan tuliskan pertanyaan Anda seputar KKPRL.';

        try {
            $response = Http::timeout(45)->acceptJson()->withHeaders([
                'x-api-key' => $key,
                'anthropic-version' => '2023-06-01',
            ])->post('https://api.anthropic.com/v1/messages', [
                'model' => config('services.anthropic.model'),
                'max_tokens' => 1000,
                'system' => self::SYSTEM_PROMPT,
                'messages' => $clean,
            ]);

            if ($response->successful()) {
                $reply = collect($response->json('content', []))->pluck('text')->filter()->implode('');
                if ($reply !== '') return $reply;
            }
            Log::warning('Anthropic assistant request failed', ['status' => $response->status(), 'error_type' => $response->json('error.type')]);
        } catch (ConnectionException $exception) {
            Log::warning('Anthropic assistant connection failed', ['message' => $exception->getMessage()]);
        }

        return 'Maaf, terjadi kendala teknis saat menghubungi asisten. Silakan coba lagi sebentar lagi atau hubungi hotline BPRL Makassar.';
    }
}
