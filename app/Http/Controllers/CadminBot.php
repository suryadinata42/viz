<?php

namespace App\Http\Controllers;

use App\Models\MadminBot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CadminBot extends Controller
{
    public function index(Request $request)
    {
        $judul = 'Kelola Chatbot';

        $query = MadminBot::orderBy('updated_at', 'desc');
        $cari = trim((string) $request->query('cari', ''));

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('pertanyaan', 'like', '%' . $cari . '%')
                  ->orWhere('jawaban', 'like', '%' . $cari . '%');
            });
        }

        $daftarFaqDb = $query->get();
        $statusChatbotDb = DB::table('pengaturan_chatbot')->orderBy('id', 'asc')->first();

        $statusChatbot = [
            'aktif' => isset($statusChatbotDb) ? (bool) $statusChatbotDb->is_aktif : true,
            'waktu' => isset($statusChatbotDb->updated_at)
                ? tanggalIndo($statusChatbotDb->updated_at, true)
                : '-',
        ];

        $daftarFaqAdmin = $daftarFaqDb->map(function ($row) {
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
        $faq = MadminBot::find((int) $id);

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
        $pengaturan = DB::table('pengaturan_chatbot')->orderBy('id', 'asc')->first();
        $statusBaru = !($pengaturan ? (bool) $pengaturan->is_aktif : true);

        if ($pengaturan) {
            DB::table('pengaturan_chatbot')
                ->where('id', $pengaturan->id)
                ->update(['is_aktif' => $statusBaru ? 1 : 0, 'updated_at' => now()]);
        } else {
            DB::table('pengaturan_chatbot')->insert([
                'is_aktif'   => $statusBaru ? 1 : 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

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

        MadminBot::create([
            'pertanyaan' => $validated['pertanyaan'] ?? null,
            'jawaban'    => $validated['jawaban'],
        ]);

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

        MadminBot::where('id', (int) $id)->update([
            'pertanyaan' => $validated['pertanyaan'] ?? null,
            'jawaban'    => $validated['jawaban'],
        ]);

        return redirect()->route('admin.chatbot')->with('status', [
            'judul' => 'Data Chatbot Diperbarui',
            'pesan' => 'Perubahan data tanya jawab ChatBot berhasil disimpan ke database.',
            'icon'  => 'success',
        ]);
    }

    public function destroy($id)
    {
        MadminBot::where('id', (int) $id)->delete();

        return redirect()->route('admin.chatbot')->with('status', [
            'judul' => 'Data Chatbot Dihapus',
            'pesan' => 'Data tanya jawab berhasil dihapus dari database.',
            'icon'  => 'success',
        ]);
    }
}
