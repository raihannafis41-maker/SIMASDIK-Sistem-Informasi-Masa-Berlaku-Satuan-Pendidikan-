<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function kirimPesan(string $nomor, string $pesan): array
    {
        $token = config('services.whatsapp.token');

        if (empty($token)) {
            return [
                'berhasil' => false,
                'message_id' => null,
                'pesan' => 'Token Fonnte belum dikonfigurasi.',
                'response' => null,
            ];
        }

        $nomor = $this->normalisasiNomor($nomor);

        if (!$nomor) {
            return [
                'berhasil' => false,
                'message_id' => null,
                'pesan' => 'Nomor WhatsApp tidak valid.',
                'response' => null,
            ];
        }

        try {
            $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->timeout(30)
                ->post('https://api.fonnte.com/send', [
                    'target' => $nomor,
                    'message' => $pesan,
                ]);

            $hasil = $response->json() ?? [];

            $status = $hasil['status'] ?? false;

            $berhasil = $response->successful()
                && ($status === true || $status === 'true');

            if (!$berhasil) {
                $pesanError = $hasil['detail']
                    ?? $hasil['reason']
                    ?? $hasil['message']
                    ?? 'Fonnte gagal mengirim pesan.';

                Log::warning('Pengiriman WhatsApp Fonnte gagal.', [
                    'status' => $response->status(),
                    'response' => $hasil,
                ]);

                return [
                    'berhasil' => false,
                    'message_id' => null,
                    'pesan' => is_string($pesanError)
                        ? $pesanError
                        : 'Pengiriman WhatsApp gagal.',
                    'response' => $hasil,
                ];
            }

            return [
                'berhasil' => true,
                'message_id' => $hasil['id'] ?? null,
                'pesan' => 'Permintaan pengiriman berhasil diterima Fonnte.',
                'response' => $hasil,
            ];

        } catch (\Throwable $e) {
            Log::error('Kesalahan koneksi Fonnte.', [
                'error' => $e->getMessage(),
            ]);

            return [
                'berhasil' => false,
                'message_id' => null,
                'pesan' => 'Tidak dapat terhubung ke layanan Fonnte.',
                'response' => null,
            ];
        }
    }

    private function normalisasiNomor(string $nomor): ?string
    {
        $nomor = preg_replace('/\D+/', '', $nomor);

        if (!$nomor) {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        } elseif (str_starts_with($nomor, '8')) {
            $nomor = '62' . $nomor;
        }

        if (!preg_match('/^628[0-9]{7,12}$/', $nomor)) {
            return null;
        }

        return $nomor;
    }
}
