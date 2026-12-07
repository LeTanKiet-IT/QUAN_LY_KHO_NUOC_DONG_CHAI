<?php
$h=static fn($x)=>htmlspecialchars((string)($x??''),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$fmt=static fn($x)=>number_format((float)$x,2,',','.');
$canDispatch=$selected!==null;
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/domdom-fr14-fr15.css?v=1">
<div class="page-heading"><div>
  <h1>Điều phối lệnh nhập / xuất kho</h1>
  <p>FR14 · Bộ phận Quản lý kho · Chọn yêu cầu, kho phù hợp và nhân viên phụ trách.</p>
</div></div>
<?php if($error):?><div class="flash error" role="alert"><?= $h($error) ?></div><?php endif; ?>
<section class="panel domdom-panel">
 <div class="panel-title">Yêu cầu cần điều phối</div>
 <form class="domdom-filters" method="get" action="<?= BASE_URL ?>/dispatch">
  <label>Loại yêu cầu <select name="kind"><option value="">Nhập và xuất</option>
   <option value="NHAP" <?= $kind==='NHAP'?'selected':''?>>Nhập kho</option>
   <option value="XUAT" <?= $kind==='XUAT'?'selected':''?>>Xuất kho</option>
  </select></label><button class="btn btn-primary" type="submit">Lọc</button>
 </form>
 <?php if(!$requests&&!$error):?><p class="domdom-empty">Hiện tại không có yêu cầu nhập/xuất kho chờ điều phối.</p><?php else:?>
 <div class="table-wrap"><table class="domdom-table"><thead><tr>
  <th>Mã yêu cầu</th><th>Loại</th><th>Mặt hàng</th><th>Số lượng</th><th>Kho / Người nhận lệnh</th><th>Trạng thái</th><th>Thao tác</th>
 </tr></thead><tbody>
 <?php foreach($requests as $r):?>
 <tr>
  <td><strong><?= $h($r['MaYeuCau']) ?></strong><small><?= $h($r['MaChungTu'] ?: 'Không có chứng từ') ?></small></td>
  <td><?= $r['Loai']==='NHAP'?'Nhập':'Xuất' ?></td>
  <td><?= $h($r['TenHang']) ?><small><?= $h($r['MaHang']) ?></small></td>
  <td><?= $fmt($r['SoLuongYeuCau']) ?> <?= $h($r['DonViTinh']) ?></td>
  <td><?= $h($r['TenKho'] ?: 'Chưa điều phối') ?><small><?= $h($r['TenNhanVien'] ?: 'Chưa giao nhân viên') ?></small></td>
  <td><span class="domdom-chip <?= $r['DieuPhoiTrangThai']==='CHO_DIEU_PHOI'?'warning':'success' ?>">
      <?= $r['DieuPhoiTrangThai']==='CHO_DIEU_PHOI'?'Chờ điều phối':'Đã điều phối' ?>
  </span></td>
  <td><a class="btn btn-light" href="<?= BASE_URL ?>/dispatch?<?= $h(http_build_query(['type'=>$r['Loai'],'id'=>$r['MaYeuCau'],'kind'=>$kind])) ?>#dispatch-form"><?= $r['DieuPhoiTrangThai']==='CHO_DIEU_PHOI'?'Điều phối':'Thay đổi' ?></a></td>
 </tr>
 <?php endforeach; ?></tbody></table></div>
 <?php endif; ?>
</section>
<?php if($canDispatch):?>
<section id="dispatch-form" class="panel domdom-panel">
 <div class="panel-title">Thông tin điều phối · <?= $h($selected['MaYeuCau']) ?></div>
 <p class="hint">Hàng hóa: <strong><?= $h($selected['TenHang']) ?></strong> (<?= $h($selected['MaHang']) ?>).
  Yêu cầu <?= $fmt($selected['SoLuongYeuCau']) ?> <?= $h($selected['DonViTinh']) ?>.
  <?= $selected['Loai']==='NHAP' ? 'Nhập từ chứng từ '.$h($selected['MaChungTu']).' · Lô: '.$h($selected['MaLo']?:'Tạo khi nhập') : 'Xuất thành phẩm từ kho có tồn phù hợp.' ?></p>
 <form method="post" action="<?= BASE_URL ?>/dispatch/save" onsubmit="return confirm('Xác nhận điều phối đến kho và nhân viên đã chọn?')">
  <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
  <input type="hidden" name="kind" value="<?= $h($selected['Loai']) ?>">
  <input type="hidden" name="request_id" value="<?= $h($selected['MaYeuCau']) ?>">
  <div class="domdom-filters">
   <label>Kho tiếp nhận / kho xuất *
    <select name="warehouse" required><option value="">-- Chọn kho hoạt động --</option>
    <?php foreach($warehouses as $wh):?>
     <option value="<?= $h($wh['MaKho']) ?>" <?= $selected['MaKho']===$wh['MaKho']?'selected':'' ?>><?= $h($wh['TenKho']) ?> · <?= $h($wh['LoaiKho']?:'Chưa phân loại') ?></option>
    <?php endforeach; ?></select>
   </label>
   <label>Nhân viên kho được giao *
    <select name="employee" required><option value="">-- Chọn nhân viên --</option>
    <?php foreach($employees as $w):?>
     <option value="<?= $h($w['MaTaiKhoan']) ?>" <?= $selected['MaNhanVienDuocGiao']===$w['MaTaiKhoan']?'selected':'' ?>><?= $h($w['HoTen'].' · '.$w['MaVaiTro']) ?></option>
    <?php endforeach; ?></select>
   </label>
  </div>
  <p class="hint">Hệ thống kiểm tra trạng thái kho, loại kho, sức chứa/tồn và vai trò nhân viên trên máy chủ. Không được thay đổi yêu cầu đã xử lý.</p>
  <button class="btn btn-primary" type="submit"><?= $selected['DieuPhoiTrangThai']==='CHO_DIEU_PHOI'?'Xác nhận điều phối':'Lưu thay đổi điều phối' ?></button>
  <a class="btn btn-light" href="<?= BASE_URL ?>/dispatch">Hủy</a>
 </form>
</section>
<?php elseif($selectedId!==''&&!$error):?><div class="flash error">Yêu cầu không tồn tại trong danh sách có thể điều phối.</div><?php endif;?>
<p class="hint">Yêu cầu xuất đã điều phối xuất hiện tại trang <a href="<?= BASE_URL ?>/exports">Lập phiếu xuất kho</a> của nhân viên được giao. Yêu cầu nhập đã giao xuất hiện trong FR16 theo đúng kho, hàng/lô và nhân viên được giao.</p>

<?php if(!$error): ?>
<section class="panel domdom-panel">
 <div class="panel-title">Tiếp nhận yêu cầu từ chứng từ nguồn</div>
 <p class="hint">Ghi nhận yêu cầu nghiệp vụ, không tự tăng hoặc giảm tồn. Yêu cầu xuất lấy từ chứng từ bên ngoài phạm vi bán hàng của hệ thống.</p>
 <details><summary><strong>Tiếp nhận yêu cầu nhập</strong></summary>
 <form method="post" action="<?= BASE_URL ?>/dispatch/create" class="domdom-filters" style="margin-top:12px">
 <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="kind" value="NHAP">
 <label>Chứng từ – mặt hàng – lô <select name="candidate" required><option value="">-- Chọn --</option><?php foreach($candidates as $c): ?><option value="<?= $h($c['MaChungTu'].'|'.$c['MaHang'].'|'.($c['MaLo']??'')) ?>"><?= $h($c['MaChungTu'].' – '.$c['TenHang'].' – '.($c['MaLo']??'Tạo lô khi nhập').' – còn '.$c['ConLai'].' '.$c['DonViTinh']) ?></option><?php endforeach; ?></select></label>
 <label>Số lượng yêu cầu <input type="number" name="quantity" min="0.01" step="0.01" required></label><button class="btn btn-primary">Tiếp nhận nhập</button>
 </form></details>
 <details style="margin-top:16px"><summary><strong>Tiếp nhận yêu cầu xuất</strong></summary>
 <form method="post" action="<?= BASE_URL ?>/dispatch/create" class="domdom-filters" style="margin-top:12px">
 <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="kind" value="XUAT">
 <label>Thành phẩm <select name="item" required><option value="">-- Chọn --</option><?php foreach($products as $product): ?><option value="<?= $h($product['MaHang']) ?>"><?= $h($product['TenHang'].' ('.$product['DonViTinh'].')') ?></option><?php endforeach; ?></select></label>
 <label>Số lượng <input type="number" name="quantity" min="0.01" step="0.01" required></label><label>Người nhận <input name="recipient" maxlength="120" required></label><label>Mã chứng từ <input name="reference" maxlength="50" required></label><button class="btn btn-primary">Tiếp nhận xuất</button>
 </form></details>
</section>
<?php endif; ?>
