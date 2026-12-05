<?php

class MaterialsController
{
    public function index(): void
    {
        $db = Database::conn();

        $stmt = $db->prepare("
            SELECT MaHang, TenHang, DonViTinh, TrangThai
            FROM hang_hoa
            WHERE LoaiHang = 'NGUYEN_LIEU'
            ORDER BY MaHang
        ");

        $stmt->execute();
        $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require dirname(__DIR__) . '/views/materials/layout.php';
    }
}