<?php

namespace App\Models;

class Alert extends BaseModel
{
    protected $table = 'canh_bao';

    public function getActiveByUnit($unitId = null, $limit = 10, $cropId = null)
    {
        $sql = "SELECT cb.*, dv.ten_don_vi, c.ten_cay
                FROM {$this->table} cb
                LEFT JOIN tinh_sl dv ON dv.id = cb.id_don_vi
                LEFT JOIN cay_trong c ON c.id = cb.id_cay
                WHERE cb.trang_thai = 'hien_thi'
                  AND NOW() BETWEEN cb.thoi_gian_bat_dau AND cb.thoi_gian_ket_thuc";
        $params = [];

        if ($unitId) {
            $sql .= " AND (cb.id_don_vi = :unit_id OR cb.id_don_vi IS NULL)";
            $params['unit_id'] = $unitId;
        }

        if ($cropId) {
            $sql .= " AND (cb.id_cay = :crop_id OR cb.id_cay IS NULL)";
            $params['crop_id'] = $cropId;
        }

        $sql .= " ORDER BY cb.thoi_gian_bat_dau DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, \PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByStaff($staffId)
    {
        $sql = "SELECT cb.*, dv.ten_don_vi, c.ten_cay
                FROM {$this->table} cb
                LEFT JOIN tinh_sl dv ON dv.id = cb.id_don_vi
                LEFT JOIN cay_trong c ON c.id = cb.id_cay
                WHERE cb.id_can_bo = :staff
                ORDER BY cb.ngay_tao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['staff' => $staffId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
