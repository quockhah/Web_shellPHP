<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a6e58ff 0%, #616892ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .upload-container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 8px;
            font-size: 24px;
            font-weight: 600;
        }
        
        .description {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 30px 20px;
            margin-bottom: 20px;
            background: #fafafa;
            transition: all 0.3s ease;
        }
        
        .upload-area:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }
        
        .file-input {
            display: none;
        }
        
        .file-label {
            display: block;
            cursor: pointer;
            color: #333;
            font-weight: 500;
        }
        
        .upload-icon {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 10px;
        }
        
        .upload-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .upload-btn:active {
            transform: translateY(0);
        }
        
        @media (max-width: 480px) {
            .upload-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="upload-container">
        <h1>Upload File</h1>
        <p class="description">Vui lòng chọn file để upload</p>
        
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <div class="upload-area">
                <div class="upload-icon">📁</div>
                <label for="fileToUpload" class="file-label">
                    Nhấp để chọn file hoặc kéo thả file vào đây
                </label>
                <input type="file" name="fileToUpload" id="fileToUpload" class="file-input">
            </div>
            
            <button type="submit" class="upload-btn" name="submit">
                Upload File
                </button>
            </form>
    </div>

    <script>
        const fileInput = document.getElementById('fileToUpload');
        const fileLabelText = document.querySelector('.file-label');
        const originalLabelHTML = fileLabelText.innerHTML;

        fileInput.addEventListener('change', function() {
            if (this.files && this.files.length > 0) {
                fileLabelText.textContent = this.files[0].name;
            } else {
                fileLabelText.innerHTML = originalLabelHTML;
            }
        });
    </script>

</body>
</html>