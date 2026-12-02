<?php

require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Csrf.php';

/**
 * Base controller: render template dengan layout, simpan pesan flash.
 */
abstract class Controller
{
    protected function render(string $view, array $data = [], bool $raw = false): void
    {
        Auth::start();
        $data['flash'] = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $data['csrf'] = Csrf::token();
        $data['csrfField'] = '<input type="hidden" name="csrf" value="' . htmlspecialchars($data['csrf'], ENT_QUOTES) . '">';
        $data['user'] = Auth::user();
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/templates/' . $view . '.php';
        if ($raw) {
            require $viewPath;
            return;
        }
        ob_start();
        require $viewPath;
        $content = ob_get_clean();
        require dirname(__DIR__) . '/templates/layout.php';
    }

    protected function flash(string $type, string $message): void
    {
        Auth::start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }

    /** Flash pesan lalu redirect (redirect mengakhiri eksekusi). */
    protected function reject(string $type, string $message, string $to): void
    {
        $this->flash($type, $message);
        $this->redirect($to);
    }

    protected function post(string $key, string $default = ''): string
    {
        return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    protected function get(string $key, string $default = ''): string
    {
        return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    /** Nomor halaman saat ini dari query string (?page=N). */
    protected function page(): int
    {
        return isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
    }

    /**
     * Saring baris in-memory pada kolom-kolom teks tertentu dengan kata kunci ?q=.
     * Digunakan entitas kecil; pencarian disimpan lewat parameter GET tanpa konkatenasi SQL.
     * @param array<int, array<string, mixed>> $rows
     * @param list<string> $columns
     * @return array<int, array<string, mixed>>
     */
    protected function filterByQuery(array $rows, array $columns): array
    {
        $q = $this->get('q');
        if ($q === '') {
            return $rows;
        }
        $needle = mb_strtolower($q);
        return array_values(array_filter($rows, function ($row) use ($columns, $needle) {
            foreach ($columns as $col) {
                if (isset($row[$col]) && mb_strtolower((string) $row[$col]) !== ''
                    && str_contains(mb_strtolower((string) $row[$col]), $needle)) {
                    return true;
                }
            }
            return false;
        }));
    }

    /**
     * Terjemahkan pesan error PDO menjadi pesan ringkas berbahasa Indonesia.
     * Pencococan dilakukan pada SQLSTATE + nama constraint (errorInfo), lalu pada nama
     * constraint di pesan, dan terakhir pesan generik. Detail internal tidak pernah ditampilkan.
     */
    protected function dbMessage(Throwable $e): string
    {
        $sqlState = '';
        $constraint = '';
        if ($e instanceof PDOException) {
            $info = $e->errorInfo;
            $sqlState = is_array($info) && isset($info[0]) ? (string) $info[0] : '';
            $constraint = is_array($info) && isset($info[2]) ? (string) $info[2] : '';
        }
        $msg = $e->getMessage();
        $haystack = $constraint . ' ' . $msg;

        /** Pesan berdasarkan nama constraint / kolom unik. */
        $map = [
            'chk_mentor' => 'Mentor tidak boleh sama dengan member.',
            'chk_nilaikpi' => 'Nilai KPI harus antara 0 dan 100.',
            'chk_periode' => 'Periode harus berformat YYYY-MM (bulan 01 sampai 12).',
            'chk_jenis' => 'Jenis transaksi hanya masuk atau keluar.',
            'chk_jumlah' => 'Jumlah harus lebih dari 0.',
            'chk_sponsor_out' => 'Sponsor hanya boleh diisi untuk transaksi masuk.',
            'cek_disjoint' => 'Member sudah memiliki peran engineer lain.',
            'uq_kompetisi' => 'Kompetisi dengan nama dan tanggal sama sudah ada.',
            'member_nohp_key' => 'Nomor HP sudah dipakai member lain.',
            'sponsor_namasponsor_key' => 'Nama sponsor sudah digunakan.',
            'divisi_namadivisi_key' => 'Nama divisi sudah digunakan.',
            'fasilitas_namafasilitas_key' => 'Nama fasilitas sudah digunakan.',
            'sponsor_id_key' => 'Kode sponsor sudah dipakai.',
            'fk_member_mentor' => 'Mentor tidak valid.',
            'fk_member_divisi' => 'Divisi masih dipakai oleh member.',
            'fk_kpi_member' => 'Member belum terdaftar.',
            'fk_pen_member' => 'Member belum terdaftar.',
            'fk_pen_proyek' => 'Proyek belum terdaftar.',
            'fk_alat_fasilitas' => 'Fasilitas masih dipakai oleh alat.',
            'fk_mt_fasilitas' => 'Fasilitas masih dipakai oleh riwayat maintenance.',
            'fk_trx_proyek' => 'Proyek masih dipakai oleh transaksi.',
            'fk_trx_sponsor' => 'Sponsor masih dipakai oleh transaksi.',
            'fk_proyek_kompetisi' => 'Kompetisi masih dipakai oleh proyek.',
            'fk_se_member' => 'Member belum terdaftar.',
            'fk_ee_member' => 'Member belum terdaftar.',
            'fk_me_member' => 'Member belum terdaftar.',
        ];
        foreach ($map as $needle => $message) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return $message;
            }
        }

        /** Pencocokan berdasarkan SQLSTATE. */
        $sqlStateMap = [
            '23505' => 'Data sudah ada, gunakan kode atau nama yang berbeda.',
            '23503' => 'Data terkait tidak ditemukan atau masih dipakai.',
            '23514' => 'Data tidak memenuhi aturan validasi.',
            '23502' => 'Kolom wajib belum diisi.',
            '22003' => 'Nilai numerik terlalu besar.',
            '22007' => 'Format tanggal atau waktu tidak valid.',
            '22008' => 'Tanggal di luar rentang yang diizinkan.',
            '22001' => 'Nilai terlalu panjang untuk kolom ini.',
        ];
        if (isset($sqlStateMap[$sqlState])) {
            return $sqlStateMap[$sqlState];
        }
        if (str_contains($haystack, 'SQLSTATE[23505]') || str_contains($haystack, 'duplicate key')) {
            return 'Data sudah ada, gunakan kode atau nama yang berbeda.';
        }
        if (str_contains($haystack, 'SQLSTATE[23503]') || str_contains($haystack, 'violates foreign key')) {
            return 'Data terkait tidak ditemukan atau masih dipakai.';
        }

        return 'Terjadi kesalahan saat menyimpan data.';
    }
}
