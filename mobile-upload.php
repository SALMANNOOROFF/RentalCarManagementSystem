<?php
// mobile-upload.php
require_once 'db/database.php';

ini_set('display_errors', 0);

$token = isset($_GET['token']) ? sanitize($conn, $_GET['token']) : null;
$error_msg = '';
$success_msg = '';

if (!$token) {
    $error_msg = 'No secure upload token was provided. Please scan the QR code again.';
} else {
    // Validate token
    $stmt = $conn->prepare("SELECT status FROM qr_uploads WHERE token = ?");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $qr = $stmt->get_result()->fetch_assoc();
    
    if (!$qr) {
        $error_msg = 'Invalid or expired upload token. Please generate a new QR code.';
    } elseif ($qr['status'] === 'uploaded') {
        $success_msg = 'This video has already been uploaded successfully! You can close this window.';
    }
}

// Process Upload POST Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error_msg && !$success_msg) {
    if (isset($_FILES['mobile_video']) && $_FILES['mobile_video']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['mobile_video'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['mp4', 'mov', 'avi', 'mpeg', 'webm', '3gp'];

        if (!in_array($ext, $allowed_exts)) {
            $error_msg = 'Invalid file type. Please select a valid video file.';
        } else {
            // Ensure uploads directory exists
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            // Generate unique filename
            $filename = 'mob_inspection_' . time() . '_' . uniqid() . '.' . $ext;
            $dest = $upload_dir . $filename;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $web_path = 'uploads/' . $filename;
                
                // Update database
                $stmt_up = $conn->prepare("UPDATE qr_uploads SET video_path = ?, status = 'uploaded' WHERE token = ?");
                $stmt_up->bind_param('ss', $web_path, $token);
                
                if ($stmt_up->execute()) {
                    $success_msg = 'Video uploaded successfully! The desktop app has been updated. You can close this screen.';
                } else {
                    $error_msg = 'Failed to update database records.';
                }
            } else {
                $error_msg = 'Failed to write uploaded file to server storage.';
            }
        }
    } else {
        $err_code = $_FILES['mobile_video']['error'] ?? -1;
        $error_msg = 'No file received or an upload error occurred (Error Code: ' . $err_code . ').';
        if ($err_code === UPLOAD_ERR_INI_SIZE || $err_code === UPLOAD_ERR_FORM_SIZE) {
            $error_msg = 'The video file size is too large. Please select a shorter or lower resolution video.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RCMS — Mobile Video Inspection</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-primary: #0d1117;
            --bg-secondary: #161b22;
            --bg-tertiary: #1c2128;
            --accent-primary: #f0a500;
            --text-primary: #e6edf3;
            --text-secondary: #8b949e;
            --border-color: #30363d;
            --success: #2ea043;
            --danger: #f85149;
            --radius-md: 10px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }

        .mobile-card {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 24px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.5);
            text-align: center;
        }

        .mobile-logo {
            font-weight: 800;
            font-size: 20px;
            letter-spacing: 1px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .icon-box {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
        }

        .icon-box.accent { background-color: rgba(240, 165, 0, 0.1); color: var(--accent-primary); }
        .icon-box.success { background-color: rgba(46, 160, 67, 0.1); color: var(--success); }
        .icon-box.danger { background-color: rgba(248, 81, 73, 0.1); color: var(--danger); }

        .btn-upload {
            background-color: var(--accent-primary);
            color: #0d1117;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 6px;
            border: none;
            width: 100%;
            margin-top: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-upload:hover {
            background-color: #d4920a;
        }

        /* File input style overlay */
        .file-select-box {
            border: 2px dashed var(--border-color);
            border-radius: var(--radius-md);
            padding: 30px 20px;
            background-color: var(--bg-tertiary);
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            margin-bottom: 15px;
        }

        .file-select-box:hover {
            border-color: var(--accent-primary);
        }

        .hidden-file-input {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .progress-bar-container {
            margin-top: 15px;
            display: none;
        }
        
        .progress {
            background-color: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            height: 12px;
            overflow: hidden;
        }
        
        .progress-bar {
            background-color: var(--accent-primary);
            width: 0%;
            height: 100%;
            transition: width 0.1s ease;
        }
    </style>
</head>
<body>

    <div class="mobile-card">
        <div class="mobile-logo text-accent">
            <i class="fa-solid fa-car-side"></i> RCMS MOBILE
        </div>

        <?php if ($error_msg): ?>
            <!-- Error State -->
            <div class="icon-box danger">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <h4 class="mb-2">Upload Blocked</h4>
            <p class="text-secondary mb-4" style="font-size: 13px;"><?= htmlspecialchars($error_msg) ?></p>
            <button onclick="location.reload();" class="btn btn-outline-secondary w-100 py-2.5">
                <i class="fa-solid fa-rotate-right me-1"></i> Try Again
            </button>
            
        <?php elseif ($success_msg): ?>
            <!-- Success State -->
            <div class="icon-box success">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h4 class="mb-2">Upload Completed</h4>
            <p class="text-secondary mb-0" style="font-size: 13px;"><?= htmlspecialchars($success_msg) ?></p>
            
        <?php else: ?>
            <!-- Normal Upload Form State -->
            <div class="icon-box accent">
                <i class="fa-solid fa-video"></i>
            </div>
            <h4 class="mb-2">Vehicle Video Inspection</h4>
            <p class="text-secondary mb-4" style="font-size: 13px;">Record or select a brief video showing the car's current condition, scratch areas, or fuel level.</p>

            <form id="mobile_upload_form" action="" method="POST" enctype="multipart/form-data">
                <div class="file-select-box">
                    <i class="fa-solid fa-camera-retro fa-2xl mb-3 text-secondary d-block"></i>
                    <span id="file_label" class="text-white" style="font-weight: 500;">Tap to Record or Select Video</span>
                    <small class="text-secondary d-block mt-2 font-monospace" style="font-size: 10px;">Max upload size: 100MB</small>
                    <input type="file" name="mobile_video" id="mobile_video" class="hidden-file-input" accept="video/*" capture="environment" required>
                </div>

                <!-- Live Upload progress bar -->
                <div class="progress-bar-container" id="progress_container">
                    <div class="progress">
                        <div class="progress-bar" id="upload_progress"></div>
                    </div>
                    <small class="text-accent mt-2 d-block font-monospace" id="progress_text" style="font-size: 11px;">Uploading: 0%</small>
                </div>

                <button type="submit" class="btn-upload" id="submit_btn">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload to Desktop
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Script to update UI labels and show progress on upload submission -->
    <script>
        const fileInput = document.getElementById('mobile_video');
        const fileLabel = document.getElementById('file_label');
        const form = document.getElementById('mobile_upload_form');
        const progressContainer = document.getElementById('progress_container');
        const progressBar = document.getElementById('upload_progress');
        const progressText = document.getElementById('progress_text');
        const submitBtn = document.getElementById('submit_btn');

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    const filename = this.files[0].name;
                    const sizeMB = (this.files[0].size / (1024 * 1024)).toFixed(1);
                    fileLabel.innerHTML = `<strong>Selected:</strong> ${filename} (${sizeMB}MB)`;
                }
            });
        }

        if (form) {
            form.addEventListener('submit', function(e) {
                // We will use standard XMLHttpRequest with upload listeners to show progress bar
                e.preventDefault();
                
                const file = fileInput.files[0];
                if (!file) return;

                if (file.size > 100 * 1024 * 1024) {
                    alert('File is too large. Limit is 100MB.');
                    return;
                }

                const formData = new FormData();
                formData.append('mobile_video', file);

                const xhr = new XMLHttpRequest();
                
                // Show progress bar
                progressContainer.style.display = 'block';
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Uploading...';

                xhr.upload.addEventListener('progress', function(event) {
                    if (event.lengthComputable) {
                        const percent = Math.round((event.loaded / event.total) * 100);
                        progressBar.style.width = percent + '%';
                        progressText.innerText = 'Uploading: ' + percent + '%';
                    }
                });

                xhr.addEventListener('load', function() {
                    // Force complete reload to display success card handled by PHP
                    // We submit standard form to display success cards, or just refresh the page
                    // Since the current URL has the token, refreshing will display success card if PHP completed saving
                    document.open();
                    document.write(xhr.responseText);
                    document.close();
                });

                xhr.addEventListener('error', function() {
                    alert('An error occurred during upload. Please try again.');
                    progressContainer.style.display = 'none';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-cloud-arrow-up"></i> Upload to Desktop';
                });

                xhr.open('POST', window.location.href, true);
                xhr.send(formData);
            });
        }
    </script>
</body>
</html>
