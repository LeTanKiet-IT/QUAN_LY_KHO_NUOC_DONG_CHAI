<?php require dirname(__DIR__) . '/layout/header.php'; ?>
<?php
// View quản lý nguyên liệu
$materials = $materials ?? [];
?>

<style>
.material-page {
    padding: 28px;
    color: #183153;
}

.material-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.material-header h2 {
    margin: 0;
    font-size: 25px;
}

.material-header p {
    color: #718096;
    margin-top: 8px;
}

.material-btn {
    border: none;
    border-radius: 8px;
    padding: 11px 17px;
    cursor: pointer;
    font-weight: 600;
    background: #2878d5;
    color: white;
}

.material-btn:hover {
    background: #1763b5;
}

.material-btn-secondary {
    background: #eef4fb;
    color: #285987;
}

.material-card {
    background: white;
    border: 1px solid #e0e8f2;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 5px 20px rgba(31, 65, 105, .04);
}

.material-search {
    display: flex;
    gap: 12px;
    margin-bottom: 22px;
}

.material-search input {
    flex: 1;
    padding: 12px 15px;
    border: 1px solid #d6e0ec;
    border-radius: 8px;
    outline: none;
}

.material-search input:focus {
    border-color: #2878d5;
}

.material-table {
    width: 100%;
    border-collapse: collapse;
}

.material-table th {
    background: #f2f6fb;
    color: #526781;
    text-align: left;
    font-size: 12px;
    padding: 15px 12px;
}

.material-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #e9eef5;
    font-size: 14px;
}

.material-table tr:hover {
    background: #f8fbff;
}

.material-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    background: #e1f7e9;
    color: #21844a;
    font-size: 12px;
    font-weight: 600;
}

.material-actions {
    display: flex;
    gap: 8px;
}

.material-action {
    border: 1px solid #d9e4f0;
    padding: 7px 11px;
    background: white;
    color: #2878d5;
    border-radius: 6px;
    cursor: pointer;
}

.material-action.delete {
    color: #d64545;
}

.material-empty {
    text-align: center;
    color: #8a9aaf;
    padding: 35px !important;
}

.material-modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(20, 39, 65, .45);
    align-items: center;
    justify-content: center;
    z-index: 999;
}

.material-modal.show {
    display: flex;
}

.material-modal-content {
    background: white;
    width: 520px;
    max-width: 95%;
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 15px 50px rgba(0,0,0,.15);
}

.material-modal-content h3 {
    margin-top: 0;
    margin-bottom: 22px;
}

.material-form-group {
    margin-bottom: 17px;
}

.material-form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
}

.material-form-group input,
.material-form-group select {
    width: 100%;
    box-sizing: border-box;
    padding: 11px;
    border: 1px solid #d6e0ec;
    border-radius: 8px;
}

.material-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

@media(max-width: 768px) {
    .material-page {
        padding: 15px;
    }

    .material-header {
        align-items: flex-start;
        gap: 15px;
        flex-direction: column;
    }

    .material-search {
        flex-direction: column;
    }

    .material-table-wrapper {
        overflow-x: auto;
    }
}
</style>

<div class="material-page">

    <div class="material-header">
        <div>
            <h2>Quản lý nguyên liệu</h2>
            <p>Thêm, tìm kiếm, cập nhật và quản lý thông tin nguyên liệu.</p>
        </div>

        <button class="material-btn"
                onclick="openMaterialModal('add')">
            + Thêm nguyên liệu
        </button>
    </div>

    <div class="material-card">

        <div class="material-search">
            <input type="text"
                   id="materialSearch"
                   placeholder="Tìm theo mã nguyên liệu hoặc tên nguyên liệu...">

            <button class="material-btn"
                    onclick="searchMaterials()">
                Tìm kiếm
            </button>

            <button class="material-btn material-btn-secondary"
                    onclick="resetMaterialSearch()">
                Làm mới
            </button>
        </div>

        <div class="material-table-wrapper">
            <table class="material-table">
                <thead>
                    <tr>
                        <th>MÃ NGUYÊN LIỆU</th>
                        <th>TÊN NGUYÊN LIỆU</th>
                        <th>ĐƠN VỊ TÍNH</th>
                        <th>SỐ LƯỢNG</th>
                        <th>TRẠNG THÁI</th>
                        <th>THAO TÁC</th>
                    </tr>
                </thead>

                <tbody id="materialTableBody">

                <?php if (!empty($materials)): ?>

                    <?php foreach ($materials as $material): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($material['MaHang'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($material['TenHang'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($material['DonViTinh'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($material['SoLuongTon'] ?? '0') ?>
                        </td>

                        <td>
                            <span class="material-status">
                                <?= htmlspecialchars($material['TrangThai'] ?? 'ACTIVE') ?>
                            </span>
                        </td>

                        <td>
                            <div class="material-actions">

                                <button class="material-action"
                                        onclick="openMaterialModal('edit', this)">
                                    Sửa
                                </button>

                                <button class="material-action delete"
                                        onclick="confirmDeleteMaterial(this)">
                                    Xóa
                                </button>

                            </div>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="material-empty">
                            Chưa có dữ liệu nguyên liệu.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Modal thêm / sửa nguyên liệu -->
<div class="material-modal" id="materialModal">

    <div class="material-modal-content">

        <h3 id="materialModalTitle">Thêm nguyên liệu</h3>

        <div class="material-form-group">
            <label>Mã nguyên liệu</label>
            <input type="text" id="materialCode"
                   placeholder="Nhập mã nguyên liệu">
        </div>

        <div class="material-form-group">
            <label>Tên nguyên liệu</label>
            <input type="text" id="materialName"
                   placeholder="Nhập tên nguyên liệu">
        </div>

        <div class="material-form-group">
            <label>Đơn vị tính</label>
            <select id="materialUnit">
                <option value="">-- Chọn đơn vị tính --</option>
                <option value="Kg">Kg</option>
                <option value="Thùng">Thùng</option>
                <option value="Cuộn">Cuộn</option>
                <option value="Cái">Cái</option>
                <option value="Chai">Chai</option>
            </select>
        </div>

        <div class="material-form-group">
            <label>Trạng thái</label>
            <select id="materialStatus">
                <option value="ACTIVE">Đang hoạt động</option>
                <option value="INACTIVE">Ngừng hoạt động</option>
            </select>
        </div>

        <div class="material-modal-footer">
            <button class="material-btn material-btn-secondary"
                    onclick="closeMaterialModal()">
                Hủy
            </button>

            <button class="material-btn"
                    onclick="submitMaterialForm()">
                Xác nhận
            </button>
        </div>

    </div>
</div>

<script>
function openMaterialModal(mode, button = null) {
    const modal = document.getElementById('materialModal');
    const title = document.getElementById('materialModalTitle');

    title.textContent = mode === 'add'
        ? 'Thêm nguyên liệu'
        : 'Cập nhật nguyên liệu';

    modal.classList.add('show');
}

function closeMaterialModal() {
    document.getElementById('materialModal').classList.remove('show');
}

function searchMaterials() {
    const keyword = document
        .getElementById('materialSearch')
        .value.toLowerCase();

    document.querySelectorAll('#materialTableBody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });
}

function resetMaterialSearch() {
    document.getElementById('materialSearch').value = '';

    document.querySelectorAll('#materialTableBody tr').forEach(row => {
        row.style.display = '';
    });
}

function confirmDeleteMaterial(button) {
    if (confirm('Bạn có chắc chắn muốn xóa nguyên liệu này?')) {
        // Chỉ minh họa giao diện.
        // Chưa kết nối xử lý xóa.
        alert('Đây là giao diện minh họa. Chức năng xóa chưa được kết nối.');
    }
}

function submitMaterialForm() {
    alert('Đây là giao diện minh họa. Chức năng lưu chưa được kết nối.');
}

document.getElementById('materialSearch')
    .addEventListener('keyup', searchMaterials);
</script>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>