<?php
require_once "../app/core/Database.php";

class Kegiatan
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database)->conn;
    }

    public function getAllWithUser()
    {
        return $this->db->query(
            "SELECT kegiatan.*, users.Username 
             FROM kegiatan 
             LEFT JOIN users ON kegiatan.IdUser = users.IdUser
             ORDER BY HariTanggal DESC"
        );
    }

    public function getById($id)
    {
        $id = (int)$id;
        return $this->db
            ->query("SELECT * FROM kegiatan WHERE IdKegiatan=$id")
            ->fetch_assoc();
    }

    public function getByTanggal($awal, $akhir) {
    $awal  = $this->db->real_escape_string($awal);
    $akhir = $this->db->real_escape_string($akhir);

    $sql = "SELECT * FROM kegiatan
            WHERE HariTanggal BETWEEN '$awal' AND '$akhir'
            ORDER BY HariTanggal ASC";

    return $this->db->query($sql);
    }
    
    public function add($data, $foto = "")
    {
        $IdUser         = (int)$data['IdUser'];
        $HariTanggal    = $this->db->real_escape_string($data['HariTanggal']);
        $NamaKegiatan   = $this->db->real_escape_string($data['NamaKegiatan']);
        $Materi         = $this->db->real_escape_string($data['Materi']);
        $JumlahPeserta  = (int)$data['JumlahPeserta'];
        $KendalaSolusi  = $this->db->real_escape_string($data['KendalaSolusi']);
        $Foto           = $this->db->real_escape_string($foto);

        $sql = "INSERT INTO kegiatan 
                (IdUser, HariTanggal, NamaKegiatan, Materi, JumlahPeserta, KendalaSolusi, Foto)
                VALUES 
                ($IdUser, '$HariTanggal', '$NamaKegiatan', '$Materi', $JumlahPeserta, '$KendalaSolusi', '$Foto')";

        return $this->db->query($sql);
    }

    public function update($data, $foto = "")
    {
        $IdKegiatan     = (int)$data['IdKegiatan'];
        $IdUser         = (int)$data['IdUser'];
        $HariTanggal    = $this->db->real_escape_string($data['HariTanggal']);
        $NamaKegiatan   = $this->db->real_escape_string($data['NamaKegiatan']);
        $Materi         = $this->db->real_escape_string($data['Materi']);
        $JumlahPeserta  = (int)$data['JumlahPeserta'];
        $KendalaSolusi  = $this->db->real_escape_string($data['KendalaSolusi']);

        if ($foto === "") {
            $sql = "UPDATE kegiatan SET
                    HariTanggal='$HariTanggal',
                    NamaKegiatan='$NamaKegiatan',
                    Materi='$Materi',
                    JumlahPeserta=$JumlahPeserta,
                    KendalaSolusi='$KendalaSolusi',
                    IdUser=$IdUser
                    WHERE IdKegiatan=$IdKegiatan";
        } else {
            $foto = $this->db->real_escape_string($foto);
            $sql = "UPDATE kegiatan SET
                    HariTanggal='$HariTanggal',
                    NamaKegiatan='$NamaKegiatan',
                    Materi='$Materi',
                    JumlahPeserta=$JumlahPeserta,
                    KendalaSolusi='$KendalaSolusi',
                    Foto='$foto',
                    IdUser=$IdUser
                    WHERE IdKegiatan=$IdKegiatan";
        }

        return $this->db->query($sql);
    }

    public function delete($id)
    {
        $id = (int)$id;
        return $this->db->query("DELETE FROM kegiatan WHERE IdKegiatan=$id");
    }
}
