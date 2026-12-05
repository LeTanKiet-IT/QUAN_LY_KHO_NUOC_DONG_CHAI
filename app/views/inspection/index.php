
<?php require dirname(__DIR__) . '/layout/header.php'; ?>
<div class="inspection-page">

    <div class="page-header">
        <div>
            <h2>Danh sách lô hàng chờ kiểm định</h2>
            <p>Tra cứu và xem thông tin các lô hàng cần kiểm định.</p>
        </div>
    </div>

    <div class="inspection-card">

        <div class="search-bar">
            <input
                type="text"
                id="searchLot"
                placeholder="Tìm theo mã lô hoặc tên mặt hàng..."
            >

            <button type="button" onclick="searchLot()">
                Tìm kiếm
            </button>

            <button type="button" class="btn-secondary"
                    onclick="location.reload()">
                Làm mới
            </button>
        </div>

        <div class="table-responsive">
            <table class="inspection-table" id="lotTable">
                <thead>
                    <tr>
                        <th>Mã lô</th>
                        <th>Mặt hàng</th>
                        <th>Loại hàng</th>
                        <th>Số lượng</th>
                        <th>Mã phiếu nhập</th>
                        <th>Ngày nhập</th>
                        <th>Kho lưu trữ</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($lots)): ?>
                        <?php foreach ($lots as $lot): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($lot['MaLo']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lot['TenHang']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lot['LoaiHang']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lot['SoLuongNhap']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lot['MaPhieuNhap']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lot['NgayNhap']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lot['TenKho']) ?>
                                </td>

                                <td>
                                    <span class="status-pending">
                                        Chờ kiểm định
                                    </span>
                                </td>

                                <td>
                                    <?php if ($mode === 'entry'): ?>

                                        <a href="<?= BASE_URL ?>/inspection/detail?id=<?= urlencode($lot['MaLo']) ?>&mode=entry">
                                            Nhập kết quả
                                        </a>

                                    <?php else: ?>

                                        <a href="<?= BASE_URL ?>/inspection/detail?id=<?= urlencode($lot['MaLo']) ?>&mode=view">
                                            Xem chi tiết
                                        </a>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="empty-data">
                                Không có lô hàng chờ kiểm định.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
.inspection-page {
    padding: 28px;
    color: #183153;
}

.page-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 28px;
}

.page-header h2 {
    margin: 0 0 8px;
    font-size: 24px;
}

.page-header p {
    color: #718096;
    margin: 0;
}

.inspection-card {
    background: #fff;
    border: 1px solid #dce5f2;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(20, 50, 90, 0.04);
}

.search-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.search-bar input {
    flex: 1;
    min-width: 0;
    padding: 11px 14px;
    border: 1px solid #d4deed;
    border-radius: 7px;
    outline: none;
}

.search-bar input:focus {
    border-color: #2878d8;
}

.search-bar button {
    border: none;
    border-radius: 7px;
    padding: 10px 18px;
    background: #2878d8;
    color: white;
    cursor: pointer;
}

.search-bar .btn-secondary {
    background: #edf2f8;
    color: #344967;
}

.table-responsive {
    overflow-x: auto;
}

.inspection-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.inspection-table th {
    background: #f2f6fc;
    color: #526782;
    padding: 14px 12px;
    text-align: left;
    white-space: nowrap;
}

.inspection-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #e5edf6;
}

.inspection-table tbody tr:hover {
    background: #f8fbff;
}

.status-pending {
    background: #fff1c9;
    color: #9a6700;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.btn-view {
    display: inline-block;
    padding: 7px 12px;
    border: 1px solid #d5e2f3;
    border-radius: 6px;
    color: #2878d8;
    text-decoration: none;
    white-space: nowrap;
}

.btn-view:hover {
    background: #eaf3ff;
}

.empty-data {
    text-align: center;
    padding: 35px !important;
    color: #8998ad;
}
</style>

<script>
function searchLot() {
    const keyword = document
        .getElementById('searchLot')
        .value.toLowerCase();

    document.querySelectorAll('#lotTable tbody tr').forEach(row => {
        row.style.display = row.textContent
            .toLowerCase()
            .includes(keyword) ? '' : 'none';
    });
}
</script>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>