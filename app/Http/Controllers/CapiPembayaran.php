<?php

namespace App\Http\Controllers;

use App\Models\Mpembayaran;
use App\Models\Mpesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CapiPembayaran extends Controller
{
    private function jsonResponse(string $status, string $message, mixed $data = null, int $httpCode = 200, ?array $extra = null): JsonResponse
    {
        $payload = [
            'status'  => $status,
            'message' => $message,
        ];

        if ($data !== null) {
            $payload['data'] = $data;
        }

        if ($extra !== null) {
            $payload = array_merge($payload, $extra);
        }

        return response()->json($payload, $httpCode, [], JSON_PRETTY_PRINT);
    }

    private function kodePesanan(): string
    {
        $awalan = 'ORD-' . date('ym');
        $terakhir = Mpesanan::where('no_pesanan', 'like', $awalan . '%')
            ->orderByDesc('no_pesanan')
            ->value('no_pesanan');

        $nomorBaru = $terakhir ? ((int) substr((string) $terakhir, strlen($awalan))) + 1 : 1;

        return $awalan . str_pad((string) $nomorBaru, 4, '0', STR_PAD_LEFT);
    }

    public function buatSnap(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id_layanan'      => 'required|integer',
            'kategori'        => 'required|in:Desain Grafis,3D Modelling',
            'jenis_pekerjaan' => 'required|string|max:120',
            'nama_proyek'     => 'required|string|max:150',
            'deskripsi'       => 'required|string|max:2000',
            'tenggat'         => 'required|date|after:today',
            'format_hasil'    => 'required|string|max:120',
            'mode_desainer'   => 'required|in:Otomatis,Pilih Sendiri',
            'id_desainer'     => 'nullable|integer',
            'id_klien'        => 'nullable|integer',
            'file_referensi'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'link_referensi'  => 'nullable|url|max:500',
            'metode_bayar'    => 'nullable|in:Transfer Bank,E-Wallet,QRIS',
            'penyedia_bayar'  => 'nullable|string|max:120',
        ], [
            'id_layanan.required'      => 'Silakan pilih paket layanan yang tersedia.',
            'kategori.required'        => 'Kategori layanan wajib dipilih.',
            'jenis_pekerjaan.required' => 'Jenis pekerjaan wajib dipilih.',
            'nama_proyek.required'     => 'Nama proyek wajib diisi.',
            'deskripsi.required'       => 'Deskripsi brief proyek wajib diisi.',
            'tenggat.required'         => 'Tenggat yang diinginkan wajib dipilih.',
            'tenggat.after'            => 'Tenggat pengerjaan minimal H+1 dari hari ini.',
            'format_hasil.required'    => 'Format hasil akhir wajib dipilih.',
            'mode_desainer.required'   => 'Mode pemilihan desainer wajib dipilih.',
            'file_referensi.mimes'     => 'File referensi harus berformat JPG, PNG, atau PDF.',
            'file_referensi.max'       => 'Ukuran file referensi maksimal 10 MB.',
            'link_referensi.url'       => 'Link referensi harus berupa URL yang valid (http:// atau https://).',
        ]);

        if ($validator->fails()) {
            return $this->jsonResponse('error', 'Validasi gagal', null, 422, ['errors' => $validator->errors()]);
        }

        $validated = $validator->validated();
        $mpesanan = new Mpesanan();

        $layananDb = $mpesanan->cariLayananById((int) $validated['id_layanan']);
        if (!$layananDb) {
            return $this->jsonResponse('error', 'Paket layanan tidak ditemukan atau sedang nonaktif.', null, 404);
        }

        $idKlien = !empty($validated['id_klien']) ? $mpesanan->cariKlienValidById((int) $validated['id_klien']) : null;
        $idKlien = $idKlien ?? (Auth::id() ? (int) Auth::id() : $mpesanan->ambilIdKlienFallback());
        if (!$idKlien) {
            return $this->jsonResponse('error', 'Akun klien belum tersedia di tabel users.', null, 422);
        }

        $pathFileReferensi = null;
        if ($request->hasFile('file_referensi')) {
            $file = $request->file('file_referensi');
            $namaFile = 'ref_' . date('YmdHis') . '_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
            $folderTujuan = public_path('uploads/referensi');

            if (!File::isDirectory($folderTujuan)) {
                File::makeDirectory($folderTujuan, 0755, true);
            }

            $file->move($folderTujuan, $namaFile);
            $pathFileReferensi = 'uploads/referensi/' . $namaFile;
        }

        $idDesainerPilihan = $validated['mode_desainer'] === 'Pilih Sendiri' && !empty($validated['id_desainer'])
            ? (int) $validated['id_desainer']
            : null;

        $penugasan   = $mpesanan->tetapkanDesainer($layananDb->kategori, $validated['mode_desainer'], $idDesainerPilihan);
        $noPesanan   = $this->kodePesanan();
        $totalHarga  = (int) $layananDb->harga;
        $ketRiwayat  = $penugasan['id_desainer'] !== null
            ? 'Pesanan dibuat (Menunggu Pembayaran Midtrans). Calon desainer: ' . $penugasan['nama_desainer'] . '.'
            : 'Pesanan dibuat (Menunggu Pembayaran Midtrans). Masuk antrean penugasan Admin.';

        $idPesanan = $mpesanan->simpanPesananLengkap(
            [
                'no_pesanan'        => $noPesanan,
                'id_klien'          => $idKlien,
                'id_layanan'        => $layananDb->id,
                'id_desainer'       => $penugasan['id_desainer'],
                'jenis_pekerjaan'   => $validated['jenis_pekerjaan'],
                'paket_layanan'     => deteksiPaketLayanan($layananDb->nama_layanan),
                'nama_proyek'       => $validated['nama_proyek'],
                'deskripsi'         => $validated['deskripsi'],
                'deadline'          => $validated['tenggat'],
                'format_hasil'      => $validated['format_hasil'],
                'mode_desainer'     => $validated['mode_desainer'],
                'file_referensi'    => $pathFileReferensi,
                'link_referensi'    => $validated['link_referensi'] ?? null,
                'total_harga'       => $totalHarga,
                'kuota_revisi'      => hitungKuotaRevisi($layananDb->nama_layanan),
                'status_bayar'      => 'Menunggu Pembayaran',
                'status_pengerjaan' => $penugasan['status_pengerjaan'],
            ],
            [
                'metode_pembayaran'   => $validated['metode_bayar'] ?? 'Transfer Bank',
                'penyedia_pembayaran' => $validated['penyedia_bayar'] ?? 'Midtrans Snap Sandbox',
                'jumlah_bayar'        => $totalHarga,
                'status_verifikasi'   => 'Pending',
                'waktu_bayar'         => null,
            ],
            $ketRiwayat
        );

        $serverKey = ambilServerKeyMidtrans();
        $klienData = $mpesanan->ambilDataKlienById($idKlien);
        $snapUrl   = isMidtransSandbox($serverKey)
            ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            : 'https://app.midtrans.com/snap/v1/transactions';

        $payloadMidtrans = [
            'transaction_details' => [
                'order_id'     => $noPesanan,
                'gross_amount' => $totalHarga,
            ],
            'item_details' => [
                [
                    'id'       => 'LAY-' . $layananDb->id,
                    'price'    => $totalHarga,
                    'quantity' => 1,
                    'name'     => mb_substr($layananDb->kategori . ' - ' . $layananDb->nama_layanan, 0, 50),
                ],
            ],
            'customer_details' => [
                'first_name' => $klienData->name ?? 'Klien Viz3D',
                'email'      => $klienData->email ?? 'klien@viz3d.id',
            ],
            'callbacks' => [
                'finish' => $request->getSchemeAndHttpHost() . '/pesanan/pembayaran-selesai',
                'error'  => $request->getSchemeAndHttpHost() . '/pesanan/pembayaran-gagal',
            ],
        ];

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->withoutVerifying()
                ->acceptJson()
                ->asJson()
                ->timeout(20)
                ->post($snapUrl, $payloadMidtrans);
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap API koneksi gagal', ['no_pesanan' => $noPesanan, 'error' => $e->getMessage()]);
            return $this->jsonResponse('error', 'Gagal terhubung ke server Midtrans Snap API: ' . $e->getMessage(), ['no_pesanan' => $noPesanan], 502);
        }

        if ($response->failed() || empty($response->json('token'))) {
            $pesan = $response->json('status_message')
                ?? implode('; ', (array) $response->json('error_messages', []))
                ?: 'Midtrans mengembalikan error HTTP ' . $response->status();

            Log::error('Midtrans Snap API error', ['no_pesanan' => $noPesanan, 'status' => $response->status(), 'body' => $response->body()]);
            return $this->jsonResponse('error', $pesan, ['no_pesanan' => $noPesanan], $response->status() ?: 502);
        }

        $body = $response->json() ?? [];
        $snapToken = (string) $body['token'];

        (new Mpembayaran())->simpanSnapToken($idPesanan, $snapToken);

        return $this->jsonResponse(
            'success',
            'Transaksi pesanan & Midtrans Snap Token berhasil dibuat',
            [
                'id_pesanan'        => $idPesanan,
                'no_pesanan'        => $noPesanan,
                'snap_token'        => $snapToken,
                'redirect_url'      => $body['redirect_url'] ?? null,
                'total_harga'       => $totalHarga,
                'status_bayar'      => 'Menunggu Pembayaran',
                'status_pengerjaan' => $penugasan['status_pengerjaan'],
                'desainer'          => $penugasan['nama_desainer'] ?? 'Antrean Penugasan Admin',
                'mode'              => isMidtransSandbox($serverKey) ? 'sandbox' : 'production',
            ],
            201
        );
    }

    public function cekStatus(string $no_pesanan): JsonResponse
    {
        $noPesanan = trim($no_pesanan);
        $mpesanan  = new Mpesanan();
        $pesanan   = $mpesanan->cariPesananByNo($noPesanan);

        if (!$pesanan) {
            return $this->jsonResponse('error', 'Nomor pesanan ' . $noPesanan . ' tidak ditemukan di database.', null, 404);
        }

        $serverKey = ambilServerKeyMidtrans();
        $statusUrl = isMidtransSandbox($serverKey)
            ? 'https://api.sandbox.midtrans.com/v2/' . urlencode($noPesanan) . '/status'
            : 'https://api.midtrans.com/v2/' . urlencode($noPesanan) . '/status';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->withoutVerifying()
                ->acceptJson()
                ->timeout(15)
                ->get($statusUrl);
        } catch (\Throwable $e) {
            Log::error('Midtrans Status API koneksi gagal', ['no_pesanan' => $noPesanan, 'error' => $e->getMessage()]);
            return $this->jsonResponse('error', 'Gagal terhubung ke Midtrans Status API: ' . $e->getMessage(), null, 502);
        }

        $body = $response->json() ?? [];

        if ($response->status() === 404 || ($body['status_code'] ?? '') === '404') {
            $lunasDb = ($pesanan->status_bayar === 'Lunas');
            return $this->jsonResponse(
                'success',
                $lunasDb ? 'Pembayaran sudah lunas.' : 'Transaksi belum diselesaikan di halaman pembayaran Midtrans.',
                [
                    'no_pesanan'         => $pesanan->no_pesanan,
                    'lunas'              => $lunasDb,
                    'status_bayar'       => $pesanan->status_bayar,
                    'transaction_status' => $lunasDb ? 'settlement' : 'pending',
                    'payment_type'       => null,
                    'desainer'           => $pesanan->nama_desainer ?: 'Antrean Penugasan Admin',
                    'status_pengerjaan'  => $pesanan->status_pengerjaan,
                ]
            );
        }

        if ($response->failed()) {
            $pesan = $body['status_message'] ?? ('Midtrans mengembalikan error HTTP ' . $response->status());
            return $this->jsonResponse('error', $pesan, ['no_pesanan' => $noPesanan], $response->status() ?: 502);
        }

        $transactionStatus = strtolower((string) ($body['transaction_status'] ?? 'pending'));
        $fraudStatus       = strtolower((string) ($body['fraud_status'] ?? ''));
        $paymentType       = isset($body['payment_type']) ? (string) $body['payment_type'] : null;

        $isLunas = $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && ($fraudStatus === '' || $fraudStatus === 'accept'));

        if ($isLunas) {
            $mpesanan->tandaiPembayaranLunas((int) $pesanan->id, formatMetodeMidtrans($paymentType));
            $pesanan = $mpesanan->cariPesananByNo($noPesanan) ?? $pesanan;
        } elseif (in_array($transactionStatus, ['expire', 'cancel', 'deny'], true)) {
            (new Mpembayaran())->perbaruiStatusVerifikasi((int) $pesanan->id, 'Ditolak', formatMetodeMidtrans($paymentType));
        }

        $lunasFinal = ($pesanan->status_bayar === 'Lunas') || $isLunas;

        return $this->jsonResponse(
            'success',
            $lunasFinal ? 'Pembayaran terverifikasi lunas oleh Midtrans.' : 'Status pembayaran saat ini: ' . strtoupper($transactionStatus) . '.',
            [
                'no_pesanan'         => $pesanan->no_pesanan,
                'lunas'              => $lunasFinal,
                'status_bayar'       => $lunasFinal ? 'Lunas' : $pesanan->status_bayar,
                'transaction_status' => $transactionStatus,
                'payment_type'       => $paymentType,
                'desainer'           => $pesanan->nama_desainer ?: 'Antrean Penugasan Admin',
                'status_pengerjaan'  => $pesanan->status_pengerjaan,
            ]
        );
    }

    public function midtransCallback(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id'           => 'required|string|max:60',
            'status_code'        => 'required',
            'gross_amount'       => 'required',
            'signature_key'      => 'required|string',
            'transaction_status' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->jsonResponse('error', 'Validasi gagal', null, 422, ['errors' => $validator->errors()]);
        }

        $orderId           = (string) $request->input('order_id');
        $statusCode        = (string) $request->input('status_code');
        $grossAmount       = (string) $request->input('gross_amount');
        $signatureDiterima = (string) $request->input('signature_key');
        $signatureValid    = hash('sha512', $orderId . $statusCode . $grossAmount . ambilServerKeyMidtrans());

        if (!hash_equals($signatureValid, $signatureDiterima)) {
            return $this->jsonResponse('error', 'Signature key Midtrans tidak valid (Unauthorized).', null, 401);
        }

        $mpesanan = new Mpesanan();
        $pesanan  = $mpesanan->cariPesananByNo($orderId);

        if (!$pesanan) {
            return $this->jsonResponse('error', 'Pesanan ' . $orderId . ' tidak ditemukan.', null, 404);
        }

        $transactionStatus = strtolower((string) $request->input('transaction_status'));
        $fraudStatus       = strtolower((string) $request->input('fraud_status', ''));
        $paymentType       = $request->input('payment_type') ? (string) $request->input('payment_type') : null;

        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && ($fraudStatus === '' || $fraudStatus === 'accept'))) {
            $mpesanan->tandaiPembayaranLunas((int) $pesanan->id, formatMetodeMidtrans($paymentType));
        } elseif (in_array($transactionStatus, ['expire', 'cancel', 'deny'], true)) {
            (new Mpembayaran())->perbaruiStatusVerifikasi((int) $pesanan->id, 'Ditolak', formatMetodeMidtrans($paymentType));
        }

        return $this->jsonResponse(
            'success',
            'Notifikasi webhook Midtrans berhasil diverifikasi dan diproses.',
            [
                'order_id'           => $orderId,
                'transaction_status' => $transactionStatus,
                'payment_type'       => $paymentType,
            ]
        );
    }
}
