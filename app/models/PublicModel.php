<?php
require_once "../app/core/Database.php";

class PublicModel
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database)->conn;
    }

    /* ===============================
       WEB INFO (HEADER & FOOTER)
    ================================ */
    public function getWebInfo()
    {
        return $this->db
            ->query("SELECT * FROM web_info LIMIT 1")
            ->fetch_assoc();
    }

    /* ===============================
       MENU (BERDASARKAN ROLE)
    ================================ */
    public function getMenu($role)
    {
        return $this->db->query(
            "SELECT * FROM menu 
             WHERE Role='all' OR Role='$role'"
        );
    }

    /* ===============================
       HOME - INFORMASI
    ================================ */
    public function getInformasi()
    {
        return $this->db->query("SELECT * FROM informasi");
    }

    /* ===============================
       HOME - PRESTASI
    ================================ */
    public function getPrestasi()
    {
        return $this->db->query(
            "SELECT * FROM prestasi ORDER BY tahun DESC"
        );
    }

    /* ===============================
       HOME - KEGIATAN (RINGKAS)
    ================================ */
    public function getKegiatanLimit($limit = 3)
    {
        return $this->db->query(
            "SELECT * FROM kegiatan 
             ORDER BY HariTanggal DESC 
             LIMIT $limit"
        );
    }
}
