<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kartu_rfid;
use App\Models\Karyawan;
use App\Models\Prangkat_iot;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class IotController extends Controller
{
    /**
     * API SIMPAN UID BARU DARI IOT
     */
    public function saveUid(Request $request)
    {
        $request->validate([
            'uid' => 'required|string'
        ]);

        // sudah ada?
        $existing = Kartu_rfid::where('uid', $request->uid)->first();

        if ($existing) {
            return response()->json([
                'status' => false,
                'message' => 'UID sudah ada',
                'data' => $existing
            ]);
        }

        // simpan baru
        $data = Kartu_rfid::create([
            'uid' => $request->uid,
            'tanggal_register' => now(),
            'karyawan_id' => null
        ]);

        return response()->json([
            'status' => true,
            'message' => 'UID berhasil disimpan',
            'data' => $data
        ]);
    }


    /**
     * PAIRING RFID KE KARYAWAN
     */
    public function pair(Request $request)
    {
        try {
            $validated = $request->validate([
                'uid' => 'required|string|exists:kartu_rfids,uid',
                'device_id' => 'required|string|exists:prangkat_iots,device_id',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'ERROR', 'message' => 'Validasi Gagal.'], 400);
        }

        $kartu = Kartu_rfid::where('uid', $validated['uid'])->first();

        if ($kartu && $kartu->karyawan_id !== null) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Kartu sudah terdaftar.',
            ], 400);
        }

        $karyawan = Karyawan::doesntHave('kartuRfid')->first();
        if (!$karyawan) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Tidak ada karyawan tersedia.',
            ], 400);
        }

        $kartu->update(['karyawan_id' => $karyawan->id]);

        return response()->json([
            'status' => 'OK',
            'message' => 'Pairing berhasil',
            'karyawan' => $karyawan->nama,
            'uid' => $validated['uid']
        ]);
    }


    /**
     * SCAN ABSENSI RFID
     * Dengan lembur + telat istirahat
     */
    public function scan(Request $request)
    {
        try {
            $validated = $request->validate([
                'uid' => 'required|string',
                'device_id' => 'required|string|exists:prangkat_iots,device_id',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'ERROR', 'message' => 'Validasi Gagal'], 400);
        }

        // Perangkat
        $perangkat = Prangkat_iot::where('device_id', $validated['device_id'])->first();

        // Waktu
        $waktuSaatIni = now();
        if ($perangkat && strcasecmp($perangkat->lokasi, 'tangerang') === 0) {
            $waktuSaatIni = now()->setTimezone('Asia/Jakarta');
        }

        // Jam aturan
        $jamPulangDefault = "14:00:00";
        $jamIstirahatMasukDefault = "13:00:00";  //Set waktunya kalo mau test kartu
        $jamIstirahatDefault = "12:00:00";

        // Cari kartu
        $kartu = Kartu_rfid::with('karyawan')->where('uid', $validated['uid'])->first();

        if (!$kartu) {
            // simpan baru
            Kartu_rfid::create([
                'uid' => $validated['uid'],
                'tanggal_register' => $waktuSaatIni,
                'karyawan_id' => null
            ]);

            return response()->json([
                'status' => 'ERROR',
                'message' => 'Belum Terdaftar',
                'uid' => $validated['uid'],
                'jam' => $waktuSaatIni->format('H:i:s')
            ]);
        }

        if ($kartu->karyawan_id === null) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Kartu Menunggu Pairing',
                'uid' => $validated['uid'],
                'jam' => $waktuSaatIni->format('H:i:s')
            ]);
        }

        // Ambil karyawan
        $karyawan = $kartu->karyawan;

        // Cek absensi hari ini
        $today = $waktuSaatIni->toDateString();
        $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('jam_masuk', $today)
            ->first();

        $action = null;
        $message = null;

        // 1. MASUK
        if (!$absensiHariIni) {

            Absensi::create([
                'karyawan_id' => $karyawan->id,
                'uid_kartu' => $validated['uid'],
                'jam_masuk' => $waktuSaatIni,
                'perangkat_id' => $perangkat->id,
            ]);

            $action = 'ABSEN-MASUK';
            $message = 'Selamat bekerja ' . $karyawan->nama;
        }

        // 2. ISTIRAHAT KELUAR
        elseif (!$absensiHariIni->jam_istirahat_keluar) {

            $isIstirahat = $waktuSaatIni->format('H:i:s') > $jamIstirahatDefault;

            $absensiHariIni->update(['jam_istirahat' => $waktuSaatIni]);

            $action = 'ISTIRAHAT-KELUAR';
            $message = $isIstirahat
                ? 'Blum Waktunya Istirahat' . $karyawan->nama
                : 'Waktunya Istirahat ' . $karyawan->nama;
        }

        // 3. ISTIRAHAT MASUK
        elseif (!$absensiHariIni->jam_istirahat_masuk) {

            $isTelat = $waktuSaatIni->format('H:i:s') > $jamIstirahatMasukDefault;  
            $absensiHariIni->update(['jam_istirahat_masuk' => $waktuSaatIni]);

            $action = 'ISTIRAHAT-MASUK';
            $message = $isTelat
                ? 'Kamu Telat Istirahat' . $karyawan->nama
                : 'Kembali bekerja ' . $karyawan->nama;
        }

        // 4. PULANG
        elseif (!$absensiHariIni->jam_keluar) {

            $isLembur = $waktuSaatIni->format('H:i:s') > $jamPulangDefault;

            $absensiHariIni->update(['jam_keluar' => $waktuSaatIni]);

            $action = 'KELUAR';
            $message = $isLembur
                ? 'Lembur tercatat, terima kasih ' . $karyawan->nama
                : 'Sampai jumpa ' . $karyawan->nama;
        }

        // 5. DUPLIKAT
        else {
            $action = 'DUPLIKAT';
            $message = 'Absensi hari ini sudah lengkap!';
        }

        return response()->json([
            'status' => 'OK',
            'action' => $action,
            'nama_karyawan' => $karyawan->nama,
            'message' => $message,
            'jam' => $waktuSaatIni->format('H:i:s')
        ]);
    }
}
