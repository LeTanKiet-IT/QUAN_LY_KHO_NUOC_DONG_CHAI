<?php

// ==================================================
// 1. KHỞI TẠO SESSION VÀ NẠP CẤU HÌNH
// ==================================================

session_start();

require_once __DIR__ . '/../app/config/config.php';


// ==================================================
// 2. NẠP CÁC FILE CORE, MODEL VÀ CONTROLLER
// ==================================================

foreach (glob(__DIR__ . '/../app/core/*.php') as $f) {
    require_once $f;
}

foreach (glob(__DIR__ . '/../app/models/*.php') as $f) {
    require_once $f;
}

foreach (glob(__DIR__ . '/../app/controllers/*.php') as $f) {
    require_once $f;
}


// ==================================================
// 3. XÁC ĐỊNH ĐƯỜNG DẪN VÀ HTTP METHOD
// ==================================================

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

$base = rtrim(BASE_URL, '/');

// Loại bỏ BASE_URL khỏi đường dẫn nếu có
if (str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}

// Chuẩn hóa đường dẫn
$path = '/' . trim($path, '/');

// Tạo khóa định tuyến, ví dụ: GET /login
$key = $_SERVER['REQUEST_METHOD'] . ' ' . $path;


// ==================================================
// 4. KHAI BÁO ROUTE
// ==================================================

$routes = [
    // BEGIN FR14_FR15_FR19_MY_OANH
    'GET /dispatch' => [DispatchController::class, 'index'],
    'POST /dispatch/save' => [DispatchController::class, 'save'],
    'POST /dispatch/create' => [DispatchController::class, 'create'],
    'GET /movements' => [MovementController::class, 'index'],
    'GET /prints/preview' => [PrintVoucherController::class, 'preview'],
    'POST /prints/request' => [PrintVoucherController::class, 'request'],
    // END FR14_FR15_FR19_MY_OANH



    // BEGIN UC_WAREHOUSE_MY_OANH
    'GET /warehouses' => [WarehouseController::class, 'index'],
    'POST /warehouses/save' => [WarehouseController::class, 'save'],
    'POST /warehouses/delete' => [WarehouseController::class, 'delete'],
    // END UC_WAREHOUSE_MY_OANH



    // Trang chủ
    'GET /' => [
        \DashboardController::class,
        'index'
    ],

    // Đăng nhập
    'GET /login' => [
        \AuthController::class,
        'form'
    ],

    'POST /login' => [
        \AuthController::class,
        'login'
    ],

    // Đăng xuất
    'POST /logout' => [
        \AuthController::class,
        'logout'
    ],

    // Quản lý tài khoản
    'GET /accounts' => [
        \AccountController::class,
        'index'
    ],

    'POST /accounts/save' => [
        \AccountController::class,
        'save'
    ],

    'POST /accounts/delete' => [
        \AccountController::class,
        'delete'
    ],

    // Quản lý thành phẩm
    'GET /finished-goods' => [FinishedGoodsController::class, 'index'],
    'POST /finished-goods/save' => [FinishedGoodsController::class, 'save'],
    'POST /finished-goods/delete' => [FinishedGoodsController::class, 'delete'],

    // Quản lý hàng lỗi / trả về
    'GET /defects' => [
        \DefectController::class,
        'index'
    ],

    'POST /defects/save' => [
        \DefectController::class,
        'save'
    ],

    'POST /defects/delete' => [
        \DefectController::class,
        'delete'
    ],

    'POST /defects/status' => [
        \DefectController::class,
        'status'
    ],

    'POST /defects/process' => [\DefectController::class, 'process'],
    
    // Quản lý nhập kho
    'GET /imports' => [
        ImportController::class,
        'index'
    ],

    'GET /imports/create' => [
        ImportController::class,
        'create'
    ],

    'POST /imports/save' => [
        ImportController::class,
        'save'
    ],
    'GET /imports/detail' => [ImportController::class, 'detail'],

    // FR17 - Lập phiếu xuất kho
    'GET /exports' => [
        ExportController::class,
        'index'
    ],

    'POST /exports/save' => [
        ExportController::class,
        'save'
    ],

    'GET /exports/detail' => [
        ExportController::class,
        'detail'
    ],

    
    // Quản lý nguyên liệu
    'GET /materials' => [
        MaterialsController::class,
        'index'
    ],

    'POST /materials/save' => [
        MaterialsController::class,
        'save'
    ],

    'POST /materials/delete' => [
        MaterialsController::class,
        'delete'
    ],
    // Kiểm định lô hàng
    'GET /inspection' => [
        InspectionController::class,
        'index'
    ],

    'GET /inspection/detail' => [
        InspectionController::class,
        'detail'
    ],

    'POST /inspection/save' => [
        InspectionController::class,
        'save'
    ],
    'POST /exports/save'   => [ExportController::class, 'save'],
    'GET /exports/detail' => [ExportController::class, 'detail'],
    // FR11 - Kế hoạch nguyên liệu - Gia Bao
    'GET /plans'        => [PlanController::class, 'index'],
    'GET /plans/create' => [PlanController::class, 'create'],
    'GET /plans/edit'   => [PlanController::class, 'edit'],
    'GET /plans/detail' => [PlanController::class, 'detail'],
    'POST /plans/save'  => [PlanController::class, 'save'],
    'GET /plans/requirements' => [PlanController::class, 'requirements'],
    'POST /plans/delete' => [PlanController::class, 'delete'],
     // UC22 - Lap bien ban kiem ke
    'GET /inventory-counts' => [InventoryCountController::class, 'index'],
    'GET /inventory-counts/create' => [InventoryCountController::class, 'create'],
    'GET /inventory-counts/detail' => [InventoryCountController::class, 'detail'],
    'POST /inventory-counts/save' => [InventoryCountController::class, 'save'],
    'POST /inventory-counts/cancel' => [InventoryCountController::class, 'cancel'],
    // UC07 - Xem báo cáo tồn kho (chỉ đọc)
    'GET /inventory-report' => [InventoryReportController::class, 'index'],
    // UC09 - Xử lý chênh lệch kiểm kê đã xác nhận
    'GET /inventory-discrepancies' => [InventoryDiscrepancyController::class, 'index'],
    'POST /inventory-discrepancies/process' => [InventoryDiscrepancyController::class, 'process'],
    'POST /inventory-discrepancies/complete' => [InventoryDiscrepancyController::class, 'complete'],
    // FR12 - Tra cuu ton kho - Gia Bao
'GET /stock' => [StockController::class, 'index'],

// FR13 - Quan ly don dat hang - Gia Bao
'GET /orders'            => [OrderController::class, 'index'],
'GET /orders/create'     => [OrderController::class, 'create'],
'GET /orders/edit'       => [OrderController::class, 'edit'],
'GET /orders/detail'     => [OrderController::class, 'detail'],
'GET /orders/plan-lines' => [OrderController::class, 'planLines'],
'POST /orders/save'      => [OrderController::class, 'save'],
// FR08 - Phe duyet ke hoach nguyen lieu - Gia Bao
'GET /approvals'         => [ApprovalController::class, 'index'],
'GET /approvals/detail'  => [ApprovalController::class, 'detail'],
'POST /approvals/decide' => [ApprovalController::class, 'decide'],

// FR10 - Xuat file bao cao - Gia Bao
'GET /reports'           => [ReportController::class, 'index'],
'POST /reports/export'   => [ReportController::class, 'export'],
'GET /reports/download'  => [ReportController::class, 'download'],
];





// ==================================================
// 5. KIỂM TRA ROUTE VÀ ĐIỀU PHỐI REQUEST
// ==================================================

if (!isset($routes[$key])) {
    http_response_code(404);
    exit('404 - Không tìm thấy trang');
}

// Lấy controller và phương thức cần thực thi
[$c, $m] = $routes[$key];



// Khởi tạo controller và gọi phương thức

(new $c())->$m();
