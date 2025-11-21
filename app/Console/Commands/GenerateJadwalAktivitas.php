<?php

namespace App\Console\Commands;

use App\Models\AktivitasPerawatan;
use App\Models\JadwalAktivitas;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateJadwalAktivitas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jadwal:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate jadwal aktivitas perawatan berdasarkan periode';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting jadwal generation...');

        $aktivitas = AktivitasPerawatan::all();
        $generated = 0;

        foreach ($aktivitas as $item) {
            $count = $this->generateJadwalForAktivitas($item);
            $generated += $count;
        }

        $this->info("Generated {$generated} jadwal baru.");
        return Command::SUCCESS;
    }

    /**
     * Generate jadwal untuk satu aktivitas
     */
    private function generateJadwalForAktivitas(AktivitasPerawatan $aktivitas): int
    {
        $periode = $aktivitas->periode;
        $tanggalMulai = Carbon::parse($aktivitas->tanggal_mulai);
        $now = Carbon::now();
        $generated = 0;

        // Cek jadwal terakhir
        $jadwalTerakhir = $aktivitas->jadwalAktivitas()
            ->orderByDesc('tanggal_jadwal')
            ->first();

        $tanggalJadwalBerikutnya = $jadwalTerakhir 
            ? $this->hitungJadwalBerikutnya($jadwalTerakhir->tanggal_jadwal, $periode)
            : $tanggalMulai;

        // Generate jadwal untuk bulan depan
        $batasMaksimal = Carbon::now()->addMonths(2);

        while ($tanggalJadwalBerikutnya <= $batasMaksimal) {
            // Cek apakah jadwal sudah ada
            $exists = $aktivitas->jadwalAktivitas()
                ->where('tanggal_jadwal', $tanggalJadwalBerikutnya)
                ->exists();

            if (!$exists) {
                JadwalAktivitas::create([
                    'aktivitas_perawatan_id' => $aktivitas->id,
                    'tanggal_jadwal' => $tanggalJadwalBerikutnya,
                    'tanggal_jatuh_tempo' => $tanggalJadwalBerikutnya->copy()->addDays($this->convertPeriodeToDays($periode)), // Jatuh tempo berdasarkan periode
                    'status' => 'pending',
                ]);
                $generated++;
            }

            $tanggalJadwalBerikutnya = $this->hitungJadwalBerikutnya($tanggalJadwalBerikutnya, $periode);
        }

        return $generated;
    }

    /**
     * Hitung jadwal berikutnya berdasarkan periode
     */
    private function hitungJadwalBerikutnya(Carbon $tanggal, string $periode): Carbon
    {
        return match($periode) {
            'mingguan' => $tanggal->copy()->addWeek(),
            'bulanan' => $tanggal->copy()->addMonth(),
            'tahunan' => $tanggal->copy()->addYear(),
            default => $this->handlePeriodeInterval($tanggal, $periode),
        };
    }

    /**
     * Handle periode dalam format "2-12 bulan"
     */
    private function handlePeriodeInterval(Carbon $tanggal, string $periode): Carbon
    {
        // Cek format "X bulan" atau "X-Y bulan"
        if (preg_match('/(\d+)\s*(?:-\d+)?\s*bulan/i', $periode, $matches)) {
            $bulan = (int)$matches[1];
            return $tanggal->copy()->addMonths($bulan);
        }

        // Default kembali ke bulanan jika format tidak dikenali
        return $tanggal->copy()->addMonth();
    }

    /**
     * Convert periode string to number of days
     */
    private function convertPeriodeToDays(string $periode): int
    {
        return match($periode) {
            'mingguan' => 7,
            'bulanan' => 30,
            'tahunan' => 365,
            default => $this->parsePeriodeToDays($periode),
        };
    }

    /**
     * Parse periode format "X bulan" to days
     */
    private function parsePeriodeToDays(string $periode): int
    {
        // Cek format "X bulan"
        if (preg_match('/(\d+)\s*(?:-\d+)?\s*bulan/i', $periode, $matches)) {
            $bulan = (int)$matches[1];
            return $bulan * 30; // Asumsi 1 bulan = 30 hari
        }

        // Default 30 hari jika format tidak dikenali
        return 30;
    }
}
