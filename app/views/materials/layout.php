<?php
$materials = $materials ?? [];
$q = $q ?? '';

?>
<style>
.material-page{padding:28px;color:#183153}.material-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}.material-header h2{margin:0;font-size:25px}.material-header p{color:#718096;margin-top:8px}
.material-btn{border:0;border-radius:8px;padding:11px 17px;cursor:pointer;font-weight:600;background:#2878d5;color:white}.material-btn-secondary{background:#eef4fb;color:#285987}
.material-card{background:white;border:1px solid #e0e8f2;border-radius:14px;padding:22px;box-shadow:0 5px 20px rgba(31,65,105,.04)}
.material-search{display:flex;gap:12px;margin-bottom:22px}.material-search input{flex:1;padding:12px 15px;border:1px solid #d6e0ec;border-radius:8px}
.material-table{width:100%;border-collapse:collapse}.material-table th{background:#f2f6fb;color:#526781;text-align:left;font-size:12px;padding:15px 12px}.material-table td{padding:14px 12px;border-bottom:1px solid #e9eef5;font-size:14px}
.material-status{display:inline-block;padding:5px 10px;border-radius:6px;background:#e1f7e9;color:#21844a;font-size:12px;font-weight:600}.material-status.locked{background:#fff0d6;color:#8a5b00}
.material-actions{display:flex;gap:8px}.material-action{border:1px solid #d9e4f0;padding:7px 11px;background:white;color:#2878d5;border-radius:6px;cursor:pointer}.material-action.delete{color:#d64545}
.material-empty{text-align:center;color:#8a9aaf;padding:35px!important}.material-modal{display:none;position:fixed;inset:0;background:rgba(20,39,65,.45);align-items:center;justify-content:center;z-index:999}.material-modal.show{display:flex}
.material-modal-content{background:white;width:520px;max-width:95%;border-radius:14px;padding:25px;box-shadow:0 15px 50px rgba(0,0,0,.15)}.material-form-group{margin-bottom:17px}.material-form-group label{display:block;margin-bottom:8px;font-size:14px;font-weight:600}.material-form-group input,.material-form-group select{width:100%;box-sizing:border-box;padding:11px;border:1px solid #d6e0ec;border-radius:8px}.material-modal-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:25px}
@media(max-width:768px){.material-page{padding:15px}.material-header{align-items:flex-start;gap:15px;flex-direction:column}.material-search{flex-direction:column}.material-table-wrapper{overflow-x:auto}}
</style>
<div class="material-page">
  <div class="material-header"><div><h2>Quản lý nguyên liệu</h2><p>Danh mục nguyên liệu, nhóm hàng và số lượng tồn tổng hợp.</p></div>
    <button class="material-btn" onclick="openMaterialModal('add')">+ Thêm nguyên liệu</button>
  </div>
  <div class="material-card">
    <form method="POST" action="<?= BASE_URL ?>/materials/save">
      <input name="q" id="materialSearch" value="<?= htmlspecialchars($q,ENT_QUOTES,'UTF-8') ?>" placeholder="Tìm theo mã, tên hoặc nhóm nguyên liệu...">
      <button class="material-btn" type="submit">Tìm kiếm</button>
      <a class="material-btn material-btn-secondary" href="<?= BASE_URL ?>/materials" style="text-decoration:none;display:inline-flex;align-items:center">Làm mới</a>
    </form>
    <div class="material-table-wrapper"><table class="material-table">
      <thead><tr><th>MÃ</th><th>TÊN NGUYÊN LIỆU</th><th>NHÓM</th><th>ĐVT</th><th>TỔNG TỒN</th><th>TRẠNG THÁI</th><th>THAO TÁC</th></tr></thead>
      <tbody>
      <?php if ($materials): foreach($materials as $m): ?>
        <tr>
          <td><?= htmlspecialchars($m['MaHang'],ENT_QUOTES,'UTF-8') ?></td>
          <td><?= htmlspecialchars($m['TenHang'],ENT_QUOTES,'UTF-8') ?></td>
          <td><?= htmlspecialchars($m['NhomHang'] ?? '—',ENT_QUOTES,'UTF-8') ?></td>
          <td><?= htmlspecialchars($m['DonViTinh'],ENT_QUOTES,'UTF-8') ?></td>
          <td><?= number_format((float)$m['SoLuongTon'],2) ?></td>
          <td><span class="material-status <?= $m['TrangThai']==='LOCKED'?'locked':'' ?>"><?= $m['TrangThai']==='LOCKED'?'Ngừng hoạt động':'Đang hoạt động' ?></span></td>
          <td><div class="material-actions">
            <button type="button" class="material-action" onclick='openMaterialModal("edit",<?= json_encode($m,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>)'>Sửa</button>
            <?php if($m['TrangThai']==='ACTIVE'): ?><form method="POST" action="<?= BASE_URL ?>/materials/delete" onsubmit="return confirm('Ngừng hoạt động nguyên liệu này? Lịch sử nghiệp vụ sẽ được giữ lại.');">
              <input type="hidden" name="code" value="<?= htmlspecialchars($m['MaHang'],ENT_QUOTES,'UTF-8') ?>"><button class="material-action delete" type="submit">Ngừng</button>
            </form><?php endif; ?>
          </div></td>
        </tr>
      <?php endforeach; else: ?><tr><td colspan="7" class="material-empty">Không tìm thấy nguyên liệu phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </div>
</div>
<div class="material-modal" id="materialModal" role="dialog" aria-modal="true">
 <div class="material-modal-content"><h3 id="materialModalTitle">Thêm nguyên liệu</h3>
  <form method="POST" action="<?= BASE_URL ?>/materials/save" id="materialForm">
   <input type="hidden" name="old_code" id="oldCode">
   <div class="material-form-group"><label for="materialCode">Mã nguyên liệu</label><input name="code" id="materialCode" maxlength="30" required pattern="[A-Z0-9_-]+" title="Chỉ dùng chữ in hoa, số, _ hoặc -" autocomplete="off"></div>
   <div class="material-form-group"><label for="materialName">Tên nguyên liệu</label><input name="name" id="materialName" maxlength="150" required></div>
   <div class="material-form-group"><label for="materialGroup">Nhóm nguyên liệu</label><input name="group" id="materialGroup" maxlength="50" placeholder="Ví dụ: Bao bì, Nhựa"></div>
   <div class="material-form-group"><label for="materialUnit">Đơn vị tính</label><input name="unit" id="materialUnit" maxlength="30" list="materialUnits" required><datalist id="materialUnits"><option value="Kg"><option value="Cái"><option value="Thùng"><option value="Cuộn"><option value="Lít"><option value="Chai"></datalist></div>
   <div class="material-form-group"><label for="materialStatus">Trạng thái</label><select name="status" id="materialStatus"><option value="ACTIVE">Đang hoạt động</option><option value="LOCKED">Ngừng hoạt động</option></select></div>
   <div class="material-modal-footer"><button type="button" class="material-btn material-btn-secondary" onclick="closeMaterialModal()">Hủy</button><button class="material-btn" type="submit">Lưu nguyên liệu</button></div>
  </form>
 </div>
</div>
<script>
function openMaterialModal(mode, material=null){
 const modal=document.getElementById('materialModal'), form=document.getElementById('materialForm');
 form.reset(); document.getElementById('oldCode').value='';
 document.getElementById('materialModalTitle').textContent=mode==='add'?'Thêm nguyên liệu':'Cập nhật nguyên liệu';
 const code=document.getElementById('materialCode'); code.readOnly=false;
 if(mode==='edit' && material){
  document.getElementById('oldCode').value=material.MaHang;
  code.value=material.MaHang; code.readOnly=true;
  document.getElementById('materialName').value=material.TenHang||'';
  document.getElementById('materialGroup').value=material.NhomHang||'';
  document.getElementById('materialUnit').value=material.DonViTinh||'';
  document.getElementById('materialStatus').value=material.TrangThai||'ACTIVE';
 }
 modal.classList.add('show');
}
function closeMaterialModal(){document.getElementById('materialModal').classList.remove('show');}
document.getElementById('materialModal').addEventListener('click',e=>{if(e.target.id==='materialModal')closeMaterialModal();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeMaterialModal();});
</script>

