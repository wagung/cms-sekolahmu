<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\SpreadsheetHelper;
use App\Models\GtkModel;

/**
 * Controller khusus Administrator (filter role:admin) untuk Direktori Guru & Tenaga Kependidikan
 */
class GtkController extends BaseController
{
    public function index()
    {
        $typeFilter = trim((string) $this->request->getGet('jenis'));
        $q          = trim((string) $this->request->getGet('q'));

        $model = new GtkModel();
        if (in_array($typeFilter, ['Guru', 'Tenaga Kependidikan'], true)) {
            $model->where('gtk_type', $typeFilter);
        }
        if ($q !== '') {
            $model->groupStart()
                ->like('full_name', $q)
                ->orLike('nik', $q)
                ->orLike('subject_or_role', $q)
                ->groupEnd();
        }

        $list = $model->orderBy('gtk_type', 'ASC')->orderBy('full_name', 'ASC')->findAll();

        return view('admin/gtk', [
            'title'      => 'Direktori Guru & Tenaga Kependidikan',
            'activeMenu' => 'gtk',
            'gtkList'    => $list,
            'typeFilter' => $typeFilter,
            'query'      => $q,
        ]);
    }

    public function store()
    {
        $rules = [
            'nik'             => 'required|regex_match[/^[0-9]{8,20}$/]|is_unique[gtk_directory.nik]',
            'full_name'       => 'required|min_length[3]|max_length[150]',
            'gender'          => 'required|in_list[L,P]',
            'gtk_type'        => 'required|in_list[Guru,Tenaga Kependidikan]',
            'subject_or_role' => 'required|min_length[2]|max_length[150]',
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $rules['photo'] = 'is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]|max_size[photo,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photoPath = null;
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $dir = FCPATH . 'uploads/gtk';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $newName = $photo->getRandomName();
            $photo->move($dir, $newName);
            $photoPath = 'uploads/gtk/' . $newName;
        }

        $nik = trim((string) $this->request->getPost('nik'));
        $fullName = strip_tags(trim((string) $this->request->getPost('full_name')));

        (new GtkModel())->insert([
            'nik'             => $nik,
            'full_name'       => $fullName,
            'gender'          => $this->request->getPost('gender'),
            'gtk_type'        => $this->request->getPost('gtk_type'),
            'subject_or_role' => strip_tags(trim((string) $this->request->getPost('subject_or_role'))),
            'photo'           => $photoPath,
            'is_active'       => 1,
        ]);

        AuditLogger::log('GTK_CREATE', 'Menambahkan GTK: ' . $fullName . ' (' . $this->request->getPost('gtk_type') . ')');
        return redirect()->to('/admin/gtk')->with('success', 'Data Guru / Tenaga Kependidikan berhasil ditambahkan.');
    }

    public function update(string $nik)
    {
        $model = new GtkModel();
        $row   = $model->find($nik);
        if (! $row) {
            return redirect()->to('/admin/gtk')->with('error', 'Data GTK tidak ditemukan.');
        }

        $rules = [
            'full_name'       => 'required|min_length[3]|max_length[150]',
            'gender'          => 'required|in_list[L,P]',
            'gtk_type'        => 'required|in_list[Guru,Tenaga Kependidikan]',
            'subject_or_role' => 'required|min_length[2]|max_length[150]',
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $rules['photo'] = 'is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]|max_size[photo,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photoPath = $row['photo'];
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $dir = FCPATH . 'uploads/gtk';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $newName = $photo->getRandomName();
            $photo->move($dir, $newName);
            $photoPath = 'uploads/gtk/' . $newName;
        }

        $fullName = strip_tags(trim((string) $this->request->getPost('full_name')));
        $model->update($nik, [
            'full_name'       => $fullName,
            'gender'          => $this->request->getPost('gender'),
            'gtk_type'        => $this->request->getPost('gtk_type'),
            'subject_or_role' => strip_tags(trim((string) $this->request->getPost('subject_or_role'))),
            'photo'           => $photoPath,
            'is_active'       => $this->request->getPost('is_active') === '0' ? 0 : 1,
        ]);

        AuditLogger::log('GTK_UPDATE', 'Mengubah data GTK: ' . $fullName);
        return redirect()->to('/admin/gtk')->with('success', 'Data GTK berhasil diperbarui.');
    }

    public function delete(string $nik)
    {
        $model = new GtkModel();
        $row   = $model->find($nik);
        if ($row) {
            $model->delete($nik);
            AuditLogger::log('GTK_DELETE', 'Menghapus data GTK: ' . $row['full_name']);
        }
        return redirect()->to('/admin/gtk')->with('success', 'Data GTK berhasil dihapus.');
    }

    /**
     * Import data GTK dari file CSV atau Excel (.xlsx) menggunakan NIK sebagai Primary Key (Upsert)
     */
    public function import()
    {
        $file = $this->request->getFile('import_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/admin/gtk')->with('error', 'Pilih file .csv atau .xlsx yang valid untuk diimpor.');
        }

        $ext = strtolower($file->getClientExtension());
        if (! in_array($ext, ['csv', 'xlsx'], true)) {
            return redirect()->to('/admin/gtk')->with('error', 'Format file harus .csv atau .xlsx (Excel).');
        }
        if ($file->getSizeByUnit('kb') > 5120) {
            return redirect()->to('/admin/gtk')->with('error', 'Ukuran file maksimal 5 MB.');
        }

        try {
            $tmpPath = $file->getTempName();
            $rows = $ext === 'xlsx'
                ? SpreadsheetHelper::parseXlsx($tmpPath)
                : SpreadsheetHelper::parseCsv($tmpPath);
        } catch (\Throwable $e) {
            return redirect()->to('/admin/gtk')->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }

        if (count($rows) < 2) {
            return redirect()->to('/admin/gtk')->with('error', 'File kosong atau hanya berisi header.');
        }

        $model    = new GtkModel();
        $inserted = 0;
        $updated  = 0;
        $skipped  = 0;

        // Expected columns: NIK | Nama Lengkap | Jenis Kelamin (L/P) | Jenis GTK (Guru / Tenaga Kependidikan) | Mata Pelajaran / Jenis Tendik
        foreach ($rows as $idx => $cols) {
            if ($idx === 0) {
                // Skip header row if first cell is not numeric NIK
                if (! preg_match('/^[0-9]{8,20}$/', preg_replace('/[^0-9]/', '', (string) ($cols[0] ?? '')))) {
                    continue;
                }
            }

            $nik = preg_replace('/[^0-9]/', '', (string) ($cols[0] ?? ''));
            $fullName = strip_tags(trim((string) ($cols[1] ?? '')));
            $genderRaw = strtoupper(trim((string) ($cols[2] ?? 'L')));
            $typeRaw   = strtolower(trim((string) ($cols[3] ?? 'guru')));
            $detail    = strip_tags(trim((string) ($cols[4] ?? '')));

            if (! preg_match('/^[0-9]{8,20}$/', $nik) || $fullName === '') {
                $skipped++;
                continue;
            }

            $gender = str_starts_with($genderRaw, 'P') || str_starts_with($genderRaw, 'W') ? 'P' : 'L';
            $gtkType = str_contains($typeRaw, 'tenaga') || str_contains($typeRaw, 'tendik') || str_contains($typeRaw, 'tu') || str_contains($typeRaw, 'staf')
                ? 'Tenaga Kependidikan'
                : 'Guru';

            $payload = [
                'nik'             => $nik,
                'full_name'       => substr($fullName, 0, 150),
                'gender'          => $gender,
                'gtk_type'        => $gtkType,
                'subject_or_role' => substr($detail !== '' ? $detail : ($gtkType === 'Guru' ? 'Guru Mata Pelajaran' : 'Staf Tata Usaha'), 0, 150),
                'is_active'       => 1,
            ];

            if ($model->find($nik)) {
                $model->update($nik, $payload);
                $updated++;
            } else {
                $model->insert($payload);
                $inserted++;
            }
        }

        AuditLogger::log('GTK_IMPORT', "Impor GTK ({$ext}): {$inserted} baru, {$updated} diperbarui, {$skipped} dilewati.");
        return redirect()->to('/admin/gtk')->with('success', "Impor selesai: {$inserted} data baru ditambahkan, {$updated} data diperbarui, {$skipped} baris dilewati.");
    }

    /**
     * Export data GTK ke CSV (UTF-8 BOM, aman dari formula injection)
     */
    public function exportCsv()
    {
        $rows = (new GtkModel())->orderBy('gtk_type', 'ASC')->orderBy('full_name', 'ASC')->findAll();
        $fp = fopen('php://temp', 'r+');
        fwrite($fp, "\xEF\xBB\xBF"); // UTF-8 BOM for Microsoft Excel
        fputcsv($fp, ['NIK', 'Nama Lengkap', 'Jenis Kelamin', 'Jenis GTK', 'Mata Pelajaran / Jenis Tenaga Kependidikan', 'Status']);

        foreach ($rows as $r) {
            fputcsv($fp, [
                SpreadsheetHelper::sanitizeFormulaCell((string) $r['nik']),
                SpreadsheetHelper::sanitizeFormulaCell((string) $r['full_name']),
                $r['gender'] === 'P' ? 'Perempuan' : 'Laki-laki',
                $r['gtk_type'],
                SpreadsheetHelper::sanitizeFormulaCell((string) ($r['subject_or_role'] ?? '')),
                (int) $r['is_active'] === 1 ? 'Aktif' : 'Nonaktif',
            ]);
        }

        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        AuditLogger::log('GTK_EXPORT_CSV', 'Administrator mengekspor direktori GTK ke CSV.');
        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="direktori-gtk-sman9-' . date('Ymd') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Export data GTK ke Excel (.xls) dengan format teks untuk NIK agar 16 digit tidak rusak di Excel
     */
    public function exportExcel()
    {
        $rows = (new GtkModel())->orderBy('gtk_type', 'ASC')->orderBy('full_name', 'ASC')->findAll();

        $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">'
            . '<head><meta charset="utf-8"><style>td,th{border:1px solid #999;padding:4px 8px;font-family:Arial,sans-serif;font-size:11pt;} .text{mso-number-format:"\@";}</style></head>'
            . '<body><table><thead><tr style="background:#32642d;color:#fff;">'
            . '<th>NIK</th><th>Nama Lengkap</th><th>Jenis Kelamin</th><th>Jenis GTK</th><th>Mata Pelajaran / Jenis Tenaga Kependidikan</th><th>Status</th>'
            . '</tr></thead><tbody>';

        foreach ($rows as $r) {
            $html .= '<tr>'
                . '<td class="text">' . esc(SpreadsheetHelper::sanitizeFormulaCell((string) $r['nik'])) . '</td>'
                . '<td>' . esc(SpreadsheetHelper::sanitizeFormulaCell((string) $r['full_name'])) . '</td>'
                . '<td>' . ($r['gender'] === 'P' ? 'Perempuan' : 'Laki-laki') . '</td>'
                . '<td>' . esc($r['gtk_type']) . '</td>'
                . '<td>' . esc(SpreadsheetHelper::sanitizeFormulaCell((string) ($r['subject_or_role'] ?? ''))) . '</td>'
                . '<td>' . ((int) $r['is_active'] === 1 ? 'Aktif' : 'Nonaktif') . '</td>'
                . '</tr>';
        }
        $html .= '</tbody></table></body></html>';

        AuditLogger::log('GTK_EXPORT_EXCEL', 'Administrator mengekspor direktori GTK ke Excel.');
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="direktori-gtk-sman9-' . date('Ymd') . '.xls"')
            ->setBody($html);
    }

    /**
     * Unduh template CSV siap pakai untuk impor di Excel
     */
    public function downloadTemplate()
    {
        $fp = fopen('php://temp', 'r+');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, ['NIK', 'Nama Lengkap', 'Jenis Kelamin', 'Jenis GTK', 'Mata Pelajaran / Jenis Tenaga Kependidikan']);
        fputcsv($fp, ['6471010101850011', 'Budi Santoso, S.Pd.', 'L', 'Guru', 'Fisika']);
        fputcsv($fp, ['6471014502900012', 'Siti Aminah, S.Kom.', 'P', 'Tenaga Kependidikan', 'Operator Dapodik']);
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template-import-gtk-sman9.csv"')
            ->setBody($csv);
    }
}
