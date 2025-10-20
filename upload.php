<?php
$message = '';
$message_type = 'error'; // Default to error

if (isset($_POST["submit"])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Check if file was uploaded without errors
    if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0) {
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        
        // No file type check - allow all files
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            $message = "Thành công! File <strong>" . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . "</strong> đã được upload.";
            include($target_file);
            $message_type = 'success';
        } else {
            $message = "Đã xảy ra lỗi khi di chuyển file đã upload.";
        }
    } else {
        // Handle upload errors
        switch ($_FILES['fileToUpload']['error']) {
            case UPLOAD_ERR_INI_SIZE:
                $message = "Lỗi: File quá lớn, vượt quá giới hạn của máy chủ.";
                break;
            case UPLOAD_ERR_FORM_SIZE:
                $message = "Lỗi: File quá lớn, vượt quá giới hạn của form.";
                break;
            case UPLOAD_ERR_PARTIAL:
                $message = "Lỗi: File chỉ được upload một phần.";
                break;
            case UPLOAD_ERR_NO_FILE:
                $message = "Lỗi: Không có file nào được chọn.";
                break;
            default:
                $message = "Đã xảy ra lỗi không xác định khi upload.";
                break;
        }
    }
} else {
    $message = "Truy cập không hợp lệ.";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết Quả Upload</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4c6551ff 0%, #99929fff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .result-container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            width: 100%;
            text-align: center;
        }
        .message {
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-size: 16px;
            border-left: 5px solid;
            text-align: left;
        }
        .message.success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-color: #4caf50;
        }
        .message.error {
            background-color: #ffebee;
            color: #c62828;
            border-color: #f44336;
        }
        .back-btn {
            background: linear-gradient(135deg, #696f8eff 0%, #d37c24ff 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="message <?php echo $message_type; ?>">
                    echo "Tải lên thành công file: ".$file_name;
        </div>
        <a href="index.php" class="back-btn">Quay lại</a>
    </div>
</body>
</html>