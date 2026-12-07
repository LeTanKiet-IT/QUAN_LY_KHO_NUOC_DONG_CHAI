<?php
$h=static fn($x)=>htmlspecialchars((string)($x??''),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$fmt=static fn($x)=>number_format((float)$x,2,',','.');
$head=$v['head'];$type=$v['type'];
$back=$type==='NHAP'?'imports/detail':'exports/detail';
$date=$type==='NHAP'?$head['NgayNhap']:$head['NgayXuat'];
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Xem trước <?= $type==='NHAP'?'phiếu nhập':'phiếu xuất' ?> <?= $h($v['id']) ?></title>
<style>
*{box-sizing:border-box}body{font:15px/1.55 system-ui,-apple-system,'Segoe UI',sans-serif;color:#162c46;background:#f1f6fb;margin:0}
.toolbar{max-width:1000px;margin:24px auto;padding:18px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.toolbar a,.toolbar button{border:1px solid #b8d2e9;color:#0c5a8e;border-radius:9px;background:white;padding:11px 16px;text-decoration:none;font-size:15px;cursor:pointer}
.toolbar button{background:#096eae;color:white;border-color:#096eae;font-weight:700}button:disabled{opacity:.5}
.paper{max-width:840px;margin:0 auto 30px;background:#fff;padding:40px;box-shadow:0 12px 36px #11497714;border-radius:12px}
.logo{font-size:13px;letter-spacing:.12em;font-weight:800;color:#1876b5}.center{text-align:center}
h1{font-size:28px;margin:18px 0 2px}.sub{color:#62748b;font-size:14px}
.meta{display:grid;grid-template-columns:repeat(2,1fr);gap:8px 25px;margin:24px 0}.meta div{padding:8px 0;border-bottom:1px solid #e4edf4}
.meta span{display:block;font-size:12px;color:#66788c}table{width:100%;border-collapse:collapse;margin:22px 0;font-size:13px}th,td{border:1px solid #b8cbdc;padding:10px;text-align:left}th{background:#eaf5fc}td.qty{text-align:right}p.note{color:#657991;font-size:13px}.signs{display:flex;justify-content:space-around;margin-top:44px}.signs>div{text-align:center;min-height:115px}
#status{font-size:13px;color:#345873;flex:1;min-width:270px}
@media(max-width:720px){.paper{padding:20px;margin:10px}.meta{grid-template-columns:1fr}.toolbar{margin:5px}.signs{font-size:12px}}
@media print{@page{size:A4;margin:15mm}body{background:#fff;color:#000}.toolbar{display:none}.paper{box-shadow:none;padding:0;max-width:none;margin:0;border-radius:0}h1{font-size:21pt}table{page-break-inside:auto}tr{page-break-inside:avoid}th{background:#eee!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}}
</style></head><body>
<div class="toolbar"><a href="<?= BASE_URL.'/'.$back.'?id='.rawurlencode($v['id']) ?>">← Quay về chi tiết phiếu</a>
<button id="print" type="button">Chọn thiết bị in / In phiếu</button><span id="status" role="status">Chọn máy in và thông số trong hộp thoại của trình duyệt.</span></div>
<article class="paper"><div class="logo">💧 KHO NƯỚC SUỐI ĐÓNG CHAI · NHÓM ĐOM ĐÓM</div>
<div class="center"><h1>PHIẾU <?= $type==='NHAP'?'NHẬP':'XUẤT' ?> KHO</h1><div class="sub">Mã phiếu: <?= $h($v['id']) ?> · Ngày: <?= $h($date) ?></div></div>
<div class="meta">
 <div><span>Kho</span><b><?= $h($head['TenKho']) ?> (<?= $h($head['MaKho']) ?>)</b></div>
 <div><span>Người lập</span><b><?= $h($head['NguoiLapTen']?:$head['MaNguoiLap']) ?></b></div>
 <div><span>Chứng từ nguồn / liên quan</span><b><?= $h($head['MaChungTu']?:'—') ?></b></div>
 <div><span>Trạng thái</span><b><?= $h($head['TrangThai']) ?></b></div>
 <?php if($type==='XUAT'):?><div><span>Người nhận</span><b><?= $h($head['NguoiNhan']) ?></b></div>
 <div><span>Mã yêu cầu</span><b><?= $h($head['MaYeuCau']) ?></b></div><?php endif;?>
</div>
<table><thead><tr><th>STT</th><th>Mã hàng</th><th>Tên hàng</th><th>Lô</th><th>Hạn dùng</th><th>Số lượng</th></tr></thead><tbody>
<?php foreach($v['lines'] as $i=>$line):?><tr>
<td><?= $i+1 ?></td><td><?= $h($line['MaHang']) ?></td><td><?= $h($line['TenHang']) ?></td>
<td><?= $h($line['MaLo']?:'—') ?></td><td><?= $h($line['HanSuDung']?:'—') ?></td>
<td class="qty"><?= $fmt($line['SoLuong']) ?> <?= $h($line['DonViTinh']) ?></td></tr><?php endforeach;?></tbody></table>
<p class="note">Chứng từ điện tử trích từ dữ liệu đã lưu trong hệ thống. Đơn vị các mặt hàng có thể khác nhau, không cộng thành một tổng số lượng.</p>
<div class="signs"><div><strong>Người lập phiếu</strong><p>(Ký, ghi rõ họ tên)</p></div><div><strong><?= $type==='XUAT'?'Người nhận hàng':'Thủ kho' ?></strong><p>(Ký, ghi rõ họ tên)</p></div></div>
</article>
<script>
document.getElementById('print').addEventListener('click',async function(){
 const b=this,s=document.getElementById('status');b.disabled=true;s.textContent='Đang ghi nhận yêu cầu in…';
 try {
  const fd=new FormData();fd.append('csrf',<?= json_encode($csrf) ?>);
  fd.append('type',<?= json_encode($type) ?>);fd.append('id',<?= json_encode($v['id']) ?>);
  const r=await fetch(<?= json_encode(BASE_URL.'/prints/request') ?>,{method:'POST',body:fd,credentials:'same-origin'});
  const data=await r.json();if(!r.ok||!data.ok)throw new Error(data.message||'Không thể ghi nhận yêu cầu in.');
  s.textContent='Đã mở yêu cầu in. Chọn máy in phù hợp; hệ thống không xác nhận được việc in giấy đã hoàn thành.';
  window.print();
 }catch(e){s.textContent='Không thể sử dụng thiết bị in đã chọn hoặc không thể mở yêu cầu: '+e.message;}
 finally{b.disabled=false;}
});
</script></body></html>
