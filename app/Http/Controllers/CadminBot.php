<?php

namespace App\Http\Controllers;

use App\Models\MadminBot;
use Illuminate\Http\Request;

class CadminBot extends Controller
{
    public function index(Request $request)
    {
        $judul = 'Kelola Chatbot';
        $mbot = new MadminBot();

        $daftarFaqDb = $mbot->ambilSemuaFaq($request->query('cari'));
        $statusChatbotDb = $mbot->ambilPengaturan();

        $statusChatbot = [
            'aktif' => isset($statusChatbotDb) ? (bool) $statusChatbotDb->is_aktif : true,
            'waktu' => isset($statusChatbotDb->updated_at)
                ? tanggalIndo($statusChatbotDb->updated_at, true)
                : '-',
        ];

        $daftarFaqAdmin = collect($daftarFaqDb)->map(function ($row) {
            return [
                'id'         => $row->id,
                'pertanyaan' => $row->pertanyaan ?? '-',
                'jawaban'    => $row->jawaban ?? '-',
                'waktu'      => isset($row->updated_at)
                    ? tanggalIndo($row->updated_at, true)
                    : '-',
            ];
        })->all();

        return view('admin.chatbot.view', compact('judul', 'daftarFaqAdmin', 'statusChatbot'));
    }

    public function create()
    {
        $judul = 'Tambah Data Chatbot';
        return view('admin.chatbot.tambah', compact('judul'));
    }

    public function edit($id)
    {
        $judul = 'Ubah Data Chatbot';
        $mbot = new MadminBot();
        $faq = $mbot->cariFaqById((int) $id);

        if (!$faq) {
            return redirect()->route('admin.chatbot')->with('status', [
                'judul' => 'Tidak Ditemukan',
                'pesan' => 'Data tanya jawab ChatBot tidak ditemukan.',
                'icon'  => 'warning',
            ]);
        }

        return view('admin.chatbot.edit', compact('judul', 'faq'));
    }

    public function toggleStatus()
    {
        $mbot = new MadminBot();
        $statusBaru = $mbot->toggleStatus();

        return redirect()->route('admin.chatbot')->with('status', [
            'judul' => 'Status Chatbot Diperbarui',
            'pesan' => 'Viz3D Assistant sekarang berstatus ' . ($statusBaru ? 'Aktif' : 'Nonaktif') . ' di seluruh halaman Klien & Publik.',
            'icon'  => 'success',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => 'nullable|string|max:255',
            'jawaban'    => 'required|string|max:2000',
        ], [
            'jawaban.required' => 'Jawaban yang diinginkan wajib diisi.',
        ]);

        $mbot = new MadminBot();
        $mbot->simpanFaq($validated);

        return redirect()->route('admin.chatbot')->with('status', [
            'judul' => 'Data Chatbot Disimpan',
            'pesan' => 'Data tanya jawab baru berhasil ditambahkan ke database ChatBot.',
            'icon'  => 'success',
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'pertanyaan' => 'nullable|string|max:255',
            'jawaban'    => 'required|string|max:2000',
        ], [
            'jawaban.required' => 'Jawaban yang diinginkan wajib diisi.',
        ]);

        $mbot = new MadminBot();
        $mbot->ubahFaq((int) $id, $validated);

        return redirect()->route('admin.chatbot')->with('status', [
            'judul' => 'Data Chatbot Diperbarui',
            'pesan' => 'Perubahan data tanya jawab ChatBot berhasil disimpan ke database.',
            'icon'  => 'success',
        ]);
    }

    public function destroy($id)
    {
        $mbot = new MadminBot();
        $mbot->hapusFaq((int) $id);

        return redirect()->route('admin.chatbot')->with('status', [
            'judul' => 'Data Chatbot Dihapus',
            'pesan' => 'Data tanya jawab berhasil dihapus dari database.',
            'icon'  => 'success',
        ]);
    }
}
