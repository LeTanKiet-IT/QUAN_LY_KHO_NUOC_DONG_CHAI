<?php

class InspectionController
{
    public function index(): void
    {
        Auth::loginRequired();

        $model = new InspectionModel();

        $keyword = trim($_GET['keyword'] ?? '');

        // Phân biệt chế độ xem và nhập kết quả
        $mode = ($_GET['mode'] ?? 'view') === 'entry'
            ? 'entry'
            : 'view';

        $lots = $model->getPendingLots($keyword);

        require dirname(__DIR__) . '/views/inspection/index.php';
    }

    public function detail(): void
    {
        Auth::loginRequired();

        $maLo = trim($_GET['id'] ?? '');

        if ($maLo === '') {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Không tìm thấy mã lô hàng.'
            ];

            header('Location: ' . BASE_URL . '/inspection');
            exit;
        }

       $model = new InspectionModel();
        $lot = $model->getLotDetail($maLo);

        if (!$lot) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin lô hàng.'
            ];

            header('Location: ' . BASE_URL . '/inspection');
            exit;
        }

        $mode = ($_GET['mode'] ?? 'view') === 'entry'
            ? 'entry'
            : 'view';

        require dirname(__DIR__) . '/views/inspection/detail.php';
    }
    public function save(): void
    {
        Auth::loginRequired();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/inspection');
            exit;
        }

        $lotId = trim($_POST['MaLo'] ?? '');
        $result = trim($_POST['KetQua'] ?? '');
        $note = trim($_POST['GhiChu'] ?? '');

        $user = Auth::user();
        $userId = $user['MaTaiKhoan'] ?? '';

        if ($lotId === '' || $result === '' || $userId === '') {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Vui lòng nhập đầy đủ thông tin kiểm định.'
            ];

            header('Location: ' . BASE_URL . '/inspection/detail?id=' . urlencode($lotId));
            exit;
        }

        require_once dirname(__DIR__) . '/models/InspectionModel.php';

        $model = new InspectionModel();

        try {
            $success = $model->saveInspection(
                $lotId,
                $result,
                $note,
                $userId
            );

            $_SESSION['flash'] = [
                'type' => $success ? 'success' : 'error',
                'message' => $success
                    ? 'Đã lưu kết quả kiểm định.'
                    : 'Không thể lưu kết quả. Lô hàng có thể đã được kiểm định.'
            ];
            } catch (Throwable $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Có lỗi xảy ra khi lưu kết quả kiểm định.'
            ];
        }

        header('Location: ' . BASE_URL . '/inspection/detail?id=' . urlencode($lotId));
        exit;
    }
}