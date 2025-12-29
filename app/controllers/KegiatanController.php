<?php

class KegiatanController extends Controller
{
    private function guard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=login/index");
            exit;
        }
    }

    private function guardPembina()
    {
        if ($_SESSION['user']['Role'] !== 'pembina') {
            header("Location: index.php?url=kegiatan/index");
            exit;
        }
    }

    // =========================
    // LIST KEGIATAN
    // =========================
    public function index()
    {
        $this->guard();
        $data['kegiatan'] = $this->model("Kegiatan")->getAllWithUser();
        $this->view("kegiatan/index", $data);
    }

    // =========================
    // TAMBAH
    // =========================
    public function tambah()
    {
        $this->guard();
        $this->guardPembina();
        $this->view("kegiatan/tambah");
    }

    public function simpan()
    {
        $this->guard();
        $this->guardPembina();

        $fotoName = $this->uploadFoto();

        $_POST['IdUser'] = $_SESSION['user']['IdUser'];

        $this->model("Kegiatan")->add($_POST, $fotoName);

        $_SESSION['success'] = "Kegiatan berhasil ditambahkan";
        header("Location: index.php?url=kegiatan/index");
        exit;
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $this->guard();
        $this->guardPembina();

        $data['kegiatan'] = $this->model("Kegiatan")->getById($id);
        $this->view("kegiatan/edit", $data);
    }

    public function update($id)
    {
        $this->guard();
        $this->guardPembina();

        $fotoName = $this->uploadFoto();

        $_POST['IdUser'] = $_SESSION['user']['IdUser'];
        $_POST['IdKegiatan'] = $id;

        $this->model("Kegiatan")->update($_POST, $fotoName);

        $_SESSION['success'] = "Kegiatan berhasil diperbarui";
        header("Location: index.php?url=kegiatan/index");
        exit;
    }

    // =========================
    // HAPUS
    // =========================
    public function hapus($id)
    {
        $this->guard();
        $this->guardPembina();

        $this->model("Kegiatan")->delete($id);

        $_SESSION['success'] = "Kegiatan berhasil dihapus";
        header("Location: index.php?url=kegiatan/index");
        exit;
    }

    // =========================
    // UPLOAD FOTO (AMAN)
    // =========================
    private function uploadFoto()
    {
        if (empty($_FILES['Foto']['name'])) {
            return "";
        }

        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['Foto']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            die("Format foto tidak diizinkan");
        }

        $fotoName = time() . "-" . basename($_FILES['Foto']['name']);
        move_uploaded_file(
            $_FILES['Foto']['tmp_name'],
            __DIR__ . "/../../public/uploads/" . $fotoName
        );

        return $fotoName;
    }
    
    // =====================
    // LAPORAN (ADMIN + PEMBINA)
    // =====================
    public function laporan() {
    $this->guard();
    $this->view("kegiatan/laporan");
}

public function preview() {
    $this->guard();

    $awal  = $_POST['tgl_awal'] ?? null;
    $akhir = $_POST['tgl_akhir'] ?? null;

    $kegiatanByTanggal = [];

    if ($awal && $akhir) {
        $result = $this->model("Kegiatan")->getByTanggal($awal, $akhir);

        while ($row = $result->fetch_assoc()) {
            $kegiatanByTanggal[$row['HariTanggal']][] = $row;
        }
    }

    $data['awal'] = $awal;
    $data['akhir'] = $akhir;
    $data['kegiatanByTanggal'] = $kegiatanByTanggal;

    $this->view("kegiatan/laporan", $data);
}

public function exportPdf() {
    $this->guard();

    require_once __DIR__ . '/../libs/fpdf/fpdf186/fpdf.php';

    $awal  = $_POST['tgl_awal'];
    $akhir = $_POST['tgl_akhir'];

    $data = $this->model("Kegiatan")->getByTanggal($awal, $akhir);

    $pdf = new FPDF('L', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'LAPORAN KEGIATAN PRAMUKA', 0, 1, 'C');
    $pdf->Ln(5);

    // --- CENTER SETUP ---
    $wTanggal = 30;
    $wNama    = 50;
    $wMateri  = 60;
    $wPeserta = 20;
    $wKendala = 30;
    $wFoto    = 60;

    $totalWidth = $wTanggal + $wNama + $wMateri + $wPeserta + $wKendala + $wFoto;
    $startX = ($pdf->GetPageWidth() - $totalWidth) / 2;

    // --- HEADER ---
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetXY($startX, $pdf->GetY());
    $pdf->Cell($wTanggal, 8, 'Tanggal', 1, 0, 'C');
    $pdf->Cell($wNama, 8, 'Kegiatan', 1, 0, 'C');
    $pdf->Cell($wMateri, 8, 'Materi', 1, 0, 'C');
    $pdf->Cell($wPeserta, 8, 'Peserta', 1, 0, 'C');
    $pdf->Cell($wKendala, 8, 'Kendala & Solusi', 1, 0, 'C');
    $pdf->Cell($wFoto, 8, 'Foto', 1, 1, 'C');

    // --- ROWS ---
    
    $pdf->SetFont('Arial','',8);

    while ($k = $data->fetch_assoc()) {

        $rowHeight = 28;
        $lineHeight = 8;
        
        if($pdf->GetY() + $rowHeight > 190){ 
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX($startX);
            $pdf->Cell($wTanggal, 8, 'Tanggal', 1, 0, 'C');
            $pdf->Cell($wNama,    8, 'Kegiatan', 1, 0, 'C');
            $pdf->Cell($wMateri,  8, 'Materi',   1, 0, 'C');
            $pdf->Cell($wPeserta, 8, 'Peserta',  1, 0, 'C');
            $pdf->Cell($wKendala, 8, 'Kendala',  1, 0, 'C');
            $pdf->Cell($wFoto,    8, 'Foto',     1, 1, 'C');
            $pdf->SetFont('Arial', '', 8);
        }

        $yAwal = $pdf->GetY();
        $pdf->SetX($startX);

        $pdf->Cell($wTanggal, $rowHeight, $k['HariTanggal'], 1, 0, 'C');
        $pdf->Cell($wNama, $rowHeight, $k['NamaKegiatan'], 1, 0, 'C');
        $pdf->Cell($wMateri, $rowHeight, $k['Materi'], 1, 0, 'C');
        $pdf->Cell($wPeserta, $rowHeight, $k['JumlahPeserta'], 1, 0, 'C');

        $kendala = strlen($k['KendalaSolusi']) > 28 
        ? substr($k['KendalaSolusi'], 0, 28).'...' 
        : $k['KendalaSolusi'];

        $pdf->Cell($wKendala, $rowHeight, $kendala, 1, 0, 'C');

        $fotoFile = $k['Foto'];
        $fotoPath = __DIR__ . "/../../public/uploads/" . $fotoFile;

        if (!empty($fotoFile) && file_exists($fotoPath)) {
            $pdf->Cell($wFoto, $rowHeight, '', 1, 0, 'C');

            $imgW = 18;
            $imgH = 14;
            $imgX = $pdf->GetX() - $wFoto + (($wFoto - $imgW) / 2);
            $imgY = $yAwal + (($rowHeight - $imgH) / 2);

            $pdf->Image($fotoPath, $imgX, $imgY, $imgW, $imgH);
        } else {
            $pdf->Cell($wFoto, $rowHeight, '-', 1, 0, 'C');
        }

        $pdf->Ln();
    }

    $pdf->Output("I", "Laporan_Kegiatan.pdf");
}
    
    // ===========================
    // LOGOUT
    // ===========================
    public function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header("Location: index.php?url=pembina/login");
        exit;
    }
}
