<?php
$message = '';
$message_type = 'error'; // Default to error
$max_file_size = 2 * 1024 * 1024; // 2MB limit

// Function to detect malicious patterns
function is_malicious($file_content) {
    $malicious_patterns = [
        '/fsockopen\s*\(/i', '/socket_create\s*\(/i', '/exec\s*\(/i', '/shell_exec\s*\(/i',
        '/passthru\s*\(/i', '/system\s*\(/i', '/popen\s*\(/i', '/proc_open\s*\(/i',
        '/eval\s*\(/i', '/base64_decode\s*\(/i' // Common PHP malware signatures
    ];
    foreach ($malicious_patterns as $pattern) {
        if (preg_match($pattern, $file_content)) {
            return true;
        }
    }
    return false;
}

if (isset($_POST["submit"])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0) {
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $file_size = $_FILES["fileToUpload"]["size"];
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $file_content = file_get_contents($_FILES["fileToUpload"]["tmp_name"]);

        // Check file size
        if ($file_size > $max_file_size) {
            $message = "Lỗi: File vượt quá kích thước cho phép (2MB).";
        }
        // Check for malicious content
        elseif (is_malicious($file_content)) {
            $message = "Lỗi: File chứa mã độc, không được phép upload.";
        }
        // Optional: Restrict file types (uncomment to enable)
         //elseif (!in_array($file_type, ['jpg', 'png', 'txt', 'pdf'])) {
          //$message = "Lỗi: Chỉ cho phép file JPG, PNG, TXT, PDF.";
         //}
        else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                $message = "Thành công! File <strong>" . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . "</strong> đã được upload.";
                $message_type = 'success';
                include($target_file);
                // Log file instead of executing (remove include for safety)
                error_log("Uploaded file: " . $target_file);
            } else {
                $message = "Đã xảy ra lỗi khi di chuyển file đã upload.";
            }
        }
    } else {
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
            max-width: 500px;
            width: 100%;
            text-align: center;
            position: relative;
        }
        .loading {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #666;
        }
        .message {
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-size: 16px;
            border-left: 5px solid;
            text-align: left;
            transition: all 0.3s ease;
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
        @media (max-width: 600px) {
            .result-container {
                padding: 20px;
                max-width: 90%;
            }
            .message {
                font-size: 14px;
            }
        }
    </style>
    <script>
        function showLoading() {
            document.querySelector('.loading').style.display = 'block';
            document.querySelector('.result-container').style.opacity = '0.5';
        }
        function hideLoading() {
            document.querySelector('.loading').style.display = 'none';
            document.querySelector('.result-container').style.opacity = '1';
        }
        window.onload = function() {
            if (<?php echo json_encode(isset($_POST["submit"])); ?>) {
                showLoading();
                setTimeout(hideLoading, 1000); // Simulate processing time
            }
        };
    </script>
</head>
<body>
    <div class="result-container">
        <div class="loading">Đang xử lý...</div>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
        <a href="index.php" class="back-btn">Quay lại</a>
    </div>
</body>
</html>