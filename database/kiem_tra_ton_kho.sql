-- Chi doc du lieu, khong sua database.
USE qlkho_domdom_v2;
SELECT t.MaKho,t.MaHang,t.SoLuongTon AS TonTong,
 COALESCE(v.qty,0) AS TonViTri,COALESCE(l.qty,0) AS TonLo
FROM ton_kho t
LEFT JOIN (SELECT MaKho,MaHang,SUM(SoLuongTon) qty FROM ton_kho_vi_tri GROUP BY MaKho,MaHang) v ON v.MaKho=t.MaKho AND v.MaHang=t.MaHang
LEFT JOIN (SELECT x.MaKho,h.MaHang,SUM(x.SoLuongTon) qty FROM ton_lo_vi_tri x JOIN lo_hang h ON h.MaLo=x.MaLo GROUP BY x.MaKho,h.MaHang) l ON l.MaKho=t.MaKho AND l.MaHang=t.MaHang;
SELECT l.MaLo,l.MaHang,l.SoLuongDaNhapKho+l.SoLuongDieuChinh-l.SoLuongDaXuat AS TonTheoBoDem,COALESCE(x.qty,0) AS TonTheoViTri
FROM lo_hang l LEFT JOIN (SELECT MaLo,SUM(SoLuongTon) qty FROM ton_lo_vi_tri GROUP BY MaLo) x ON x.MaLo=l.MaLo
WHERE ABS(l.SoLuongDaNhapKho+l.SoLuongDieuChinh-l.SoLuongDaXuat-COALESCE(x.qty,0))>0.00001;
SELECT * FROM yeu_cau_nhap_kho;
SELECT * FROM yeu_cau_xuat_cho_dieu_phoi;
SELECT * FROM yeu_cau_xuat_kho;
