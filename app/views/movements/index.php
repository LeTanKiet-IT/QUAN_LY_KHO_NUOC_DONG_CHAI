<?php
$h=static fn($x)=>htmlspecialchars((string)($x??''),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$fmt=static fn($x)=>number_format((float)$x,2,',','.');
$nNhap=count(array_filter($entries,static fn($r)=>$r['LoaiGiaoDich']==='NHAP'));
$nXuat=count($entries)-$nNhap;
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/domdom-fr14-fr15.css?v=1">
<!-- FR15_CLICKABLE_CODE_MY_OANH: Chi tiết nằm ngay dưới mã phiếu, không cần kéo ngang -->
<style>
.domdom-first-cell-detail > summary { cursor:pointer; list-style:none; display:flex; flex-direction:column; align-items:flex-start; gap:2px; }
.domdom-first-cell-detail > summary::-webkit-details-marker { display:none; }
.domdom-first-cell-detail .domdom-click-ref { color:#0768ac; font-weight:750; text-decoration:underline; text-underline-offset:3px; overflow-wrap:anywhere; }
.domdom-first-cell-detail > summary:hover .domdom-click-ref { color:#00436f; }
.domdom-first-cell-detail > summary:focus-visible { outline:2px solid #138bd8; outline-offset:3px; border-radius:4px; }
.domdom-first-cell-detail .domdom-view-tip { color:#0c78b1; font-size:11px; margin-top:5px; font-weight:650; }
.domdom-first-cell-detail[open] .domdom-view-tip { color:#3f6782; }
.domdom-first-cell-detail .domdom-detail-content { min-width:270px; max-width:420px; width:max-content; max-width:min(420px,70vw); white-space:normal; }
</style>

<div class="page-heading"><div><h1>Theo dõi Nhập – Xuất – Tồn</h1>
<p>FR15 · Bộ phận Quản lý kho · Đối chiếu phiếu nhập, phiếu xuất và tồn hiện tại theo từng mặt hàng.</p></div></div>
<section class="panel domdom-panel"><div class="panel-title">Bộ lọc tra cứu</div>
<form class="domdom-filters" method="get" action="<?= BASE_URL ?>/movements">
 <label>Kho hàng<select name="warehouse"><option value="">Tất cả kho</option>
  <?php foreach($warehouses as $k):?><option value="<?= $h($k['MaKho']) ?>" <?= $f['warehouse']===$k['MaKho']?'selected':''?>><?= $h($k['TenKho']) ?></option><?php endforeach;?>
 </select></label>
 <label>Loại hàng<select name="type"><option value="">Tất cả</option>
  <option value="NGUYEN_LIEU" <?= $f['type']==='NGUYEN_LIEU'?'selected':''?>>Nguyên liệu</option>
  <option value="THANH_PHAM" <?= $f['type']==='THANH_PHAM'?'selected':''?>>Thành phẩm</option>
 </select></label>
 <label>Giao dịch<select name="kind"><option value="">Nhập và xuất</option>
  <option value="NHAP" <?= $f['kind']==='NHAP'?'selected':''?>>Nhập kho</option>
  <option value="XUAT" <?= $f['kind']==='XUAT'?'selected':''?>>Xuất kho</option>
 </select></label>
 <label>Từ ngày<input type="date" name="from" value="<?= $h($f['from']) ?>" required></label>
 <label>Đến ngày<input type="date" name="to" value="<?= $h($f['to']) ?>" required></label>
 <button class="btn btn-primary" type="submit">Tìm kiếm</button>
 <a class="btn btn-light" href="<?= BASE_URL ?>/movements">Đặt lại</a>
</form>
<?php if($error):?><div class="flash error" role="alert"><?= $h($error) ?></div><?php endif;?>
</section>
<?php if(!$error):?>
<div class="domdom-stats">
 <div class="domdom-stat"><small>Dòng nhập trong danh sách</small><strong><?= $nNhap ?></strong></div>
 <div class="domdom-stat"><small>Dòng xuất trong danh sách</small><strong><?= $nXuat ?></strong></div>
 <div class="domdom-stat"><small>Dòng tồn kho hiện tại</small><strong><?= count($stocks) ?></strong></div>
</div>
<section class="panel domdom-panel"><div class="panel-title">Lịch sử nhập – xuất kho</div>
<?php if(!$entries):?><p class="domdom-empty">Không có dữ liệu phù hợp với tiêu chí tìm kiếm</p>
<?php else:?>
<div class="table-wrap"><table class="domdom-table"><thead><tr>
 <th>Mã phiếu / Ngày</th><th>Giao dịch</th><th>Kho</th><th>Hàng hóa</th><th>Lô</th><th>Số lượng</th><th>Trạng thái</th>
</tr></thead><tbody>
<?php foreach($entries as $r):?><tr>
 <td>
  <details class="domdom-inline-detail domdom-first-cell-detail">
   <summary title="Bấm vào mã phiếu để xem chi tiết giao dịch">
    <span class="domdom-click-ref"><?= $h($r['MaPhieu']) ?></span>
    <small><?= $h($r['NgayGiaoDich']) ?></small>
    <span class="domdom-view-tip">Xem chi tiết ▼</span>
   </summary>
   <div class="domdom-detail-content">
    <strong>Chi tiết bản ghi</strong><br>
    Mã phiếu: <?= $h($r['MaPhieu']) ?><br>
    Ngày: <?= $h($r['NgayGiaoDich']) ?><br>
    Loại giao dịch: <?= $r['LoaiGiaoDich']==='NHAP'?'Nhập kho':'Xuất kho' ?><br>
    Kho: <?= $h($r['TenKho']) ?> (<?= $h($r['MaKho']) ?>)<br>
    Hàng: <?= $h($r['MaHang'].' – '.$r['TenHang']) ?><br>
    Lô: <?= $h($r['MaLo']?:'Chưa ghi nhận') ?><br>
    Người lập: <?= $h($r['NguoiThucHien']?:'Chưa xác định') ?><br>
    Chứng từ: <?= $h($r['MaChungTu']?:'Không có') ?><br>
    Số lượng: <?= $fmt($r['SoLuong']) ?> <?= $h($r['DonViTinh']) ?><br>
    Trạng thái: <?= $h($r['TrangThai']) ?>
   </div>
  </details>
 </td>
 <td><span class="domdom-chip <?= $r['LoaiGiaoDich']==='NHAP'?'success':'warning' ?>"><?= $r['LoaiGiaoDich']==='NHAP'?'Nhập kho':'Xuất kho' ?></span></td>
 <td><?= $h($r['TenKho']) ?></td>
 <td><?= $h($r['TenHang']) ?><small><?= $h($r['MaHang']) ?></small></td>
 <td><?= $h($r['MaLo']?:'—') ?></td>
 <td><?= $fmt($r['SoLuong']) ?> <?= $h($r['DonViTinh']) ?></td>
 <td><?= $h($r['TrangThai']) ?></td>

</tr><?php endforeach;?></tbody></table></div>
<?php endif; ?>
<p class="hint">Dữ liệu được đọc từ chi tiết phiếu nhập, chi tiết phiếu xuất. Tối đa 250 dòng mỗi loại; nếu cần đủ lịch sử, thu hẹp ngày/kho. Không cộng lẫn Kg và Thùng.</p>
</section>
<section class="panel domdom-panel"><div class="panel-title">Tồn kho hiện tại theo kho và mặt hàng</div>
<?php if(!$stocks):?><p class="domdom-empty">Chưa có dòng tồn kho phù hợp.</p><?php else:?>
<div class="table-wrap"><table class="domdom-table"><thead><tr><th>Kho</th><th>Mã hàng</th><th>Tên hàng</th><th>Loại</th><th>Tồn hiện tại</th></tr></thead><tbody>
<?php foreach($stocks as $s):?><tr><td><?= $h($s['TenKho']) ?></td><td><?= $h($s['MaHang']) ?></td><td><?= $h($s['TenHang']) ?></td><td><?= $s['LoaiHang']==='NGUYEN_LIEU'?'Nguyên liệu':'Thành phẩm' ?></td><td><strong><?= $fmt($s['SoLuongTon']) ?> <?= $h($s['DonViTinh']) ?></strong></td></tr><?php endforeach;?></tbody></table></div>
<?php endif; ?>
<p class="hint">Tồn hiện tại là số lượng tại thời điểm xem, không phải tồn quá khứ tại ngày kết thúc bộ lọc. Kết quả tối đa 150 dòng.</p></section>
<?php endif;?>
