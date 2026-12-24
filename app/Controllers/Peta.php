<?php

namespace App\Controllers;

class Peta extends BaseController
{
    public function geojson()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                k.id,
                k.nama_kecamatan,
                k.geom,
                p.kuda,
                p.sapi,
                p.kerbau,
                p.kambing,
                p.domba,
                p.ayam_petelur,
                p.ayam_pedaging,
                p.ayam_kampung,
                p.itik,
                p.puyuh,
                p.total
            FROM kecamatan k
            LEFT JOIN populasi_ternak p 
            ON k.id = p.kecamatan_id
        ");

        $features = [];

        foreach ($query->getResult() as $row) {

            if (!$row->geom) continue;

            $features[] = [
                "type" => "Feature",
                "geometry" => json_decode($row->geom),
                "properties" => [
                    "nama" => $row->nama_kecamatan,
                    "kuda" => $row->kuda ?? 0,
                    "sapi" => $row->sapi ?? 0,
                    "kerbau" => $row->kerbau ?? 0,
                    "kambing" => $row->kambing ?? 0,
                    "domba" => $row->domba ?? 0,
                    "ayam_petelur" => $row->ayam_petelur ?? 0,
                    "ayam_pedaging" => $row->ayam_pedaging ?? 0,
                    "ayam_kampung" => $row->ayam_kampung ?? 0,
                    "itik" => $row->itik ?? 0,
                    "puyuh" => $row->puyuh ?? 0,
                    "total" => $row->total ?? 0
                ]
            ];
        }

        return $this->response->setJSON([
            "type" => "FeatureCollection",
            "features" => $features
        ]);
    }
}