<?php
/** Các thay đổi tồn phải nằm trong transaction và giữ khóa kho. */
final class StockLedger
{
    public static function lockWarehouse(PDO $db,string $warehouse): array
    {
        $s=$db->prepare('SELECT * FROM kho WHERE MaKho=? FOR UPDATE'); $s->execute([$warehouse]);
        $row=$s->fetch(); if(!$row || $row['TrangThai']!=='ACTIVE') throw new RuntimeException('Kho không hoạt động.');
        return $row;
    }
    public static function assertBalanced(PDO $db,string $warehouse,string $item): void
    {
        $s=$db->prepare('SELECT SoLuongTon FROM ton_kho WHERE MaKho=? AND MaHang=? FOR UPDATE');$s->execute([$warehouse,$item]);$total=(float)$s->fetchColumn();
        $s=$db->prepare('SELECT COALESCE(SUM(SoLuongTon),0) FROM ton_kho_vi_tri WHERE MaKho=? AND MaHang=?');$s->execute([$warehouse,$item]);$positions=(float)$s->fetchColumn();
        $s=$db->prepare('SELECT COALESCE(SUM(t.SoLuongTon),0) FROM ton_lo_vi_tri t JOIN lo_hang l ON l.MaLo=t.MaLo WHERE t.MaKho=? AND l.MaHang=?');$s->execute([$warehouse,$item]);$lots=(float)$s->fetchColumn();
        if(abs($total-$positions)>0.00001 || abs($total-$lots)>0.00001) throw new RuntimeException('Tồn tổng, tồn vị trí và tồn lô không khớp. Cần đối soát trước khi ghi sổ.');
        $s=$db->prepare('SELECT COUNT(*) FROM ton_kho_vi_tri v LEFT JOIN (SELECT t.MaKho,t.MaViTri,l.MaHang,SUM(t.SoLuongTon) qty FROM ton_lo_vi_tri t JOIN lo_hang l ON l.MaLo=t.MaLo GROUP BY t.MaKho,t.MaViTri,l.MaHang) x ON x.MaKho=v.MaKho AND x.MaViTri=v.MaViTri AND x.MaHang=v.MaHang WHERE v.MaKho=? AND v.MaHang=? AND ABS(v.SoLuongTon-COALESCE(x.qty,0))>0.00001');$s->execute([$warehouse,$item]);if((int)$s->fetchColumn())throw new RuntimeException('Tồn theo từng vị trí không khớp với tồn lô.');
    }
    /** Cộng/trừ một lô tại đúng vị trí; dùng cả cho nhập và điều chỉnh đã duyệt. */
    public static function change(PDO $db,string $lot,string $warehouse,string $position,string $item,float $delta): void
    {
        if(!$db->inTransaction() || !is_finite($delta) || $delta==0 || round($delta,2)!==$delta) throw new RuntimeException('Số lượng hoặc giao dịch không hợp lệ.');
        $wh=self::lockWarehouse($db,$warehouse);
        $s=$db->prepare('SELECT l.MaHang,h.LoaiHang FROM lo_hang l JOIN hang_hoa h ON h.MaHang=l.MaHang WHERE l.MaLo=? FOR UPDATE');$s->execute([$lot]);$l=$s->fetch();
        if(!$l || $l['MaHang']!==$item || !in_array($wh['LoaiKho'],[$l['LoaiHang'],'HON_HOP'],true))throw new RuntimeException('Lô hoặc loại kho không phù hợp.');
        $s=$db->prepare("SELECT MaViTri FROM vi_tri_kho WHERE MaKho=? AND MaViTri=? AND TrangThai='ACTIVE'");$s->execute([$warehouse,$position]);if(!$s->fetch())throw new RuntimeException('Vị trí không hợp lệ hoặc đã khóa.');
        self::assertBalanced($db,$warehouse,$item);
        if($delta>0){
            $s=$db->prepare('SELECT COALESCE(SUM(SoLuongTon),0) FROM ton_kho WHERE MaKho=?');$s->execute([$warehouse]);if((float)$s->fetchColumn()+$delta>(float)$wh['SucChua']+0.00001)throw new RuntimeException('Kho không đủ sức chứa.');
            foreach([
                ['INSERT INTO ton_lo_vi_tri(MaLo,MaKho,MaViTri,SoLuongTon) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE SoLuongTon=SoLuongTon+VALUES(SoLuongTon)',[$lot,$warehouse,$position,$delta]],
                ['INSERT INTO ton_kho_vi_tri(MaKho,MaViTri,MaHang,SoLuongTon) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE SoLuongTon=SoLuongTon+VALUES(SoLuongTon)',[$warehouse,$position,$item,$delta]],
                ['INSERT INTO ton_kho(MaKho,MaHang,SoLuongTon) VALUES(?,?,?) ON DUPLICATE KEY UPDATE SoLuongTon=SoLuongTon+VALUES(SoLuongTon)',[$warehouse,$item,$delta]]
            ] as [$sql,$args]){$s=$db->prepare($sql);$s->execute($args);}
        }else{
            $qty=-$delta;
            foreach([
                ['UPDATE ton_lo_vi_tri SET SoLuongTon=SoLuongTon-? WHERE MaLo=? AND MaKho=? AND MaViTri=? AND SoLuongTon>=?',[$qty,$lot,$warehouse,$position,$qty]],
                ['UPDATE ton_kho_vi_tri SET SoLuongTon=SoLuongTon-? WHERE MaKho=? AND MaViTri=? AND MaHang=? AND SoLuongTon>=?',[$qty,$warehouse,$position,$item,$qty]],
                ['UPDATE ton_kho SET SoLuongTon=SoLuongTon-? WHERE MaKho=? AND MaHang=? AND SoLuongTon>=?',[$qty,$warehouse,$item,$qty]]
            ] as [$sql,$args]){$s=$db->prepare($sql);$s->execute($args);if($s->rowCount()!==1)throw new RuntimeException('Số lượng vượt tồn tại lô hoặc vị trí.');}
        }
    }
    /** Trừ đúng lô, phân bổ lần lượt các vị trí thực sự còn hàng. */
    public static function debitLot(PDO $db,string $warehouse,string $lot,string $item,float $qty): void
    {
        self::lockWarehouse($db,$warehouse);self::assertBalanced($db,$warehouse,$item);
        $s=$db->prepare('SELECT MaViTri,SoLuongTon FROM ton_lo_vi_tri WHERE MaKho=? AND MaLo=? AND SoLuongTon>0 ORDER BY MaViTri FOR UPDATE');$s->execute([$warehouse,$lot]);$rows=$s->fetchAll();
        $left=round($qty,2);
        foreach($rows as $r){$take=min($left,(float)$r['SoLuongTon']);if($take>0){self::change($db,$lot,$warehouse,$r['MaViTri'],$item,-$take);$left=round($left-$take,2);}if($left<=0)break;}
        if($left>0)throw new RuntimeException('Không đủ tồn lô tại kho đã chọn.');
    }
}
