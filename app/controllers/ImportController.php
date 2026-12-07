<?php

class ImportController extends BaseController
{
    /** Danh sách các phiếu nhập kho đã tạo. */
    public function index(): void
    {
        Auth::loginRequired();
        $u = Auth::user();

        $role = strtoupper(trim((string)($u['TenVaiTro'] ?? '')));
        $roleCode = strtoupper(trim((string)($u['MaVaiTro'] ?? '')));

        $permissions = $u['permissions'] ?? [];

        $isAdmin = ($role === 'ADMIN' || $roleCode === 'ADMIN');

        $warehouseRoles = [
            'NVKHO',
            'NVKHO_NL',
            'NVKHO_TP',
            'NHAN VIEN KHO',
            'NHÂN VIÊN KHO',
            'NHAN VIEN KHO NGUYEN LIEU',
            'NHÂN VIÊN KHO NGUYÊN LIỆU',
            'NHAN VIEN KHO THANH PHAM',
            'NHÂN VIÊN KHO THÀNH PHẨM'
        ];

        $canView = $isAdmin
            || in_array($role, $warehouseRoles, true)
            || in_array($roleCode, $warehouseRoles, true)
            || in_array('NHAP_NGUYENLIEU', $permissions, true)
            || in_array('NHAP_THANHPHAM', $permissions, true);

        if (!$canView) {
            http_response_code(403);
            exit('403 - Tài khoản không có quyền xem danh sách nhập kho.');
        }

        

        // Đọc và kiểm tra các bộ lọc từ URL.
        $q = trim($_GET['q'] ?? '');
        $type = $_GET['type'] ?? '';
        $status = $_GET['status'] ?? '';
        $dateFrom = trim($_GET['date_from'] ?? '');
        $dateTo = trim($_GET['date_to'] ?? '');

        if (!in_array($type, ['', 'NGUYEN_LIEU', 'THANH_PHAM'], true)) {
            $type = '';
        }

        if (!in_array($status, ['', 'DA_NHAP'], true)) {
            $status = '';
        }

        // Chỉ chấp nhận ngày theo định dạng YYYY-MM-DD.
        foreach (['dateFrom', 'dateTo'] as $dateField) {
            if ($$dateField !== '') {
                $date = DateTime::createFromFormat('!Y-m-d', $$dateField);

                if (!$date || $date->format('Y-m-d') !== $$dateField) {
                    $$dateField = '';
                }
            }
        }

        // Nếu khoảng ngày bị ngược, bỏ lọc ngày.
        if ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo) {
            $dateFrom = '';
            $dateTo = '';
        }

        if (!$isAdmin && $roleCode==='NVKHO_NL') $type='NGUYEN_LIEU';
        if (!$isAdmin && $roleCode==='NVKHO_TP') $type='THANH_PHAM';
        $filters = [
            'q' => $q,
            'type' => $type,
            'status' => $status,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];

        try {
            $model = new ImportModel();
            $imports = $model->getFilteredImportHistory($filters);
            $title = 'Danh sách phiếu nhập kho';

            $this->render('imports/list', compact(
                'title',
                'imports',
                'q',
                'type',
                'status',
                'dateFrom',
                'dateTo'
            ));
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Không thể tải danh sách phiếu nhập kho.');
        }
    }

    /** Form lập phiếu nhập kho. */
    public function create(): void
    {
        Auth::loginRequired();

        $user = Auth::user();
        $permissions = $user['permissions'] ?? [];
        $isAdmin = ($user['MaVaiTro'] ?? '') === 'ADMIN';

        $canImportRaw = $isAdmin || in_array(
            'NHAP_NGUYENLIEU',
            $permissions,
            true
        );

        $canImportFinished = $isAdmin || in_array(
            'NHAP_THANHPHAM',
            $permissions,
            true
        );

        /*
         * Nếu URL không truyền type:
         * - Chỉ có quyền nguyên liệu: mặc định NGUYEN_LIEU.
         * - Chỉ có quyền thành phẩm: mặc định THANH_PHAM.
         * - Admin hoặc có cả hai quyền: mặc định NGUYEN_LIEU.
         */
        if (!isset($_GET['type']) || trim($_GET['type']) === '') {
            if ($canImportFinished && !$canImportRaw) {
                $type = 'THANH_PHAM';
            } else {
                $type = 'NGUYEN_LIEU';
            }
        } else {
            $type = $_GET['type'];
        }

        // Không chấp nhận loại nhập kho không hợp lệ.
        if (!in_array($type, ['NGUYEN_LIEU', 'THANH_PHAM'], true)) {
            http_response_code(400);
            exit('Loại nhập kho không hợp lệ.');
        }

        // Xác định quyền tương ứng với loại nhập kho.
        $permission = ($type === 'NGUYEN_LIEU')
            ? 'NHAP_NGUYENLIEU'
            : 'NHAP_THANHPHAM';

        // Kiểm tra quyền truy cập.
        Auth::allow($permission);

        $model = new ImportModel();

        try {
            $warehouses = $model->getActiveWarehouses($type);
            $assigned=$model->assignedImports($type,(string)$user['MaTaiKhoan'],$isAdmin);
            $sourceIds=array_column($assigned,'MaChungTu');
            $sources = array_values(array_filter($model->getEligibleSources($type),static fn($x)=>in_array($x['MaChungTu'],$sourceIds,true)));
            $locations = $model->getActiveLocations();

            $sourceId = trim($_GET['source'] ?? '');
            $details = [];
            $approvedLots = [];

            $sourceIsEligible = false;
            foreach ($sources as $source) {
                if ((string)$source['MaChungTu'] === $sourceId) {
                    $sourceIsEligible = true;
                    break;
                }
            }

            if ($sourceId !== '' && $sourceIsEligible) {
                if ($type === 'NGUYEN_LIEU') {
                    // View render dùng $details; gán lô đạt vào đúng biến này.
                    $approvedLots = $model->getQualifiedMaterialLots($sourceId);
                    $details = $approvedLots;
                } else {
                    // Luồng thành phẩm giữ nguyên chi tiết chứng từ nguồn.
                    $details = $model->getSourceDetails($sourceId);
                }
            } else {
                $sourceId = '';
            }

            $forSource=array_values(array_filter($assigned,static fn($r)=>$r['MaChungTu']===$sourceId));
            if($sourceId!==''){
                $warehouses=array_values(array_filter($warehouses,static fn($w)=>in_array($w['MaKho'],array_column($forSource,'MaKho'),true)));
                $filtered=[];
                foreach($details as $item){
                    $match=array_values(array_filter($forSource,static fn($r)=>$r['MaHang']===$item['MaHang'] && ($r['MaLo']??null)===($type==='NGUYEN_LIEU'?$item['MaLo']:null)));
                    if(count($match)!==1)continue;
                    $limit=min((float)($item['SoLuongConLai']??$item['SoLuongCon']??0),(float)$match[0]['ConLai']);
                    if($limit<=0)continue;
                    $item['SoLuongConLai']=$limit;$item['MaYeuCauNhap']=$match[0]['MaYeuCau'];$item['KhoDieuPhoi']=$match[0]['MaKho'];$filtered[]=$item;
                }
                $details=$filtered;
            }
            $title = 'Lập phiếu nhập kho';

            $this->render('imports/index', compact(
                'title',
                'type',
                'warehouses',
                'sources',
                'sourceId',
                'details',
                'locations',
                'approvedLots'
            ));
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);

            exit(
                'Lỗi: ' . htmlspecialchars($e->getMessage()) .
                '<br>File: ' . htmlspecialchars($e->getFile()) .
                '<br>Line: ' . $e->getLine()
            );
        }
    }

    /** Lưu phiếu nhập kho. */
    public function save(): void
    {
        Auth::loginRequired();

        // Chỉ chấp nhận phương thức POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }

        // Xác định loại nhập kho từ dữ liệu POST.
        $type = $_POST['type'] ?? 'NGUYEN_LIEU';

        // Không chấp nhận loại nhập kho không hợp lệ.
        if (!in_array($type, ['NGUYEN_LIEU', 'THANH_PHAM'], true)) {
            http_response_code(400);
            exit('Loại nhập kho không hợp lệ.');
        }

        // Xác định quyền tương ứng với loại nhập kho.
        $permission = ($type === 'NGUYEN_LIEU')
            ? 'NHAP_NGUYENLIEU'
            : 'NHAP_THANHPHAM';

        // Kiểm tra quyền trước khi xử lý dữ liệu.
        Auth::allow($permission);

        Auth::verifyCsrf('import');
        $sourceId = trim($_POST['source'] ?? '');
        $warehouseId = trim($_POST['warehouse'] ?? '');
        $quantities = $_POST['quantities'] ?? [];
        $locations = $_POST['locations'] ?? [];
        $expiries = $_POST['expiries'] ?? [];

        if (!is_array($quantities) || !is_array($locations) || !is_array($expiries)) {
            http_response_code(400);
            exit('Dữ liệu số lượng hoặc vị trí lưu trữ không hợp lệ.');
        }

        $user = Auth::user();
        $userId = $user['MaTaiKhoan'] ?? '';

        if ($userId === '') {
            http_response_code(401);
            exit('Không xác định được tài khoản đăng nhập.');
        }

        try {
            $model = new ImportModel();

            $importId = $model->saveImport(
                $sourceId,
                $warehouseId,
                $userId,
                $quantities,
                $locations,
                $expiries,
                $type
            );

            header(
                'Location: ' . BASE_URL
                . '/imports?success=' . urlencode($importId)
            );
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());

            header(
                'Location: ' . BASE_URL
                . '/imports/create?type=' . urlencode($type)
                . '&source=' . urlencode($sourceId)
                . '&error=' . urlencode($e->getMessage())
            );
            exit;
        }
    }

    /** Xem chi tiết một phiếu nhập kho. */
    public function detail(): void
    {
        Auth::loginRequired();

        $importId = trim($_GET['id'] ?? '');

        if ($importId === '') {
            http_response_code(400);
            exit('Thiếu mã phiếu nhập kho.');
        }

        try {
            $model = new ImportModel();
            $import = $model->getImportById($importId);

            if ($import) Auth::allow($import['LoaiNhap']==='NGUYEN_LIEU'?'NHAP_NGUYENLIEU':'NHAP_THANHPHAM');
            if (!$import) {
                http_response_code(404);
                exit('Không tìm thấy phiếu nhập kho.');
            }

            $details = $model->getImportDetails($importId);
            $title = 'Chi tiết phiếu nhập kho';

            $this->render('imports/detail', compact(
                'title',
                'import',
                'details'
            ));
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);

            exit(
                'Lỗi: ' . htmlspecialchars($e->getMessage()) .
                '<br>File: ' . htmlspecialchars($e->getFile()) .
                '<br>Line: ' . $e->getLine()
            );
        }
    }
}