<?php

class HomeController extends Controller
{
    public function index()
    {
        $model = $this->model("PublicModel");

        $tab = $_GET['tab'] ?? 'informasi';

        $data['tab'] = $tab;

        if ($tab === 'informasi') {
            $data['informasi'] = $model->getInformasi();
        } 
        elseif ($tab === 'kegiatan') {
            $data['kegiatan'] = $model->getKegiatanLimit(10);
        } 
        elseif ($tab === 'prestasi') {
            $data['prestasi'] = $model->getPrestasi();
        }

        $this->view("home/index", $data);
    }
}
