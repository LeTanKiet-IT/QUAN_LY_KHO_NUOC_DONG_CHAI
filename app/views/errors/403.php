
<?php
$title = 'Không đủ quyền truy cập';
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1e293b;
        }

        .error-container {
            width: min(480px, 92%);
            background: #fff;
            padding: 40px 32px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,.08);
            text-align: center;
            animation: fadeIn .45s ease;
        }

        .icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #fff7ed;
            color: #f59e0b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            animation: pulse 2s infinite;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 12px;
            color: #1e293b;
        }

        .description {
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
            margin-bottom: 12px;
        }

        .notice {
            background: #fff7ed;
            color: #9a3412;
            padding: 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
            margin: 20px 0;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-home {
            background: #2563eb;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
    </style>
</head>

<body>
    <div class="error-container">
        <div class="icon">⚠</div>

        <h1>Không đủ quyền truy cập</h1>

        <p class="description">
            Tài khoản của bạn không được phép thực hiện chức năng này.
        </p>

        <div class="notice">
            Chức năng này chỉ dành cho tài khoản được cấp quyền tương ứng.
            Nếu bạn cho rằng đây là nhầm lẫn, vui lòng liên hệ quản trị viên.
        </div>

        <div class="buttons">
            <button class="btn btn-back" onclick="history.back()">
                ← Quay lại
            </button>

            <a class="btn btn-home" href="<?= BASE_URL ?>/">
                Trang chủ
            </a>
        </div>
    </div>
</body>
</html>
