<?php
$response = ['status' => 'error', 'message' => 'Unknown error'];

$uploadDir = __DIR__ . '/uploads/apk1/';
$finalFilename = 'IMobileinsurance.apk';
$targetFile = $uploadDir . $finalFilename;

// Create folder if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['apkFile'])) {
    $file = $_FILES['apkFile'];

    // Handle upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $response['message'] = 'The uploaded file exceeds the allowed size limit.';
                break;
            case UPLOAD_ERR_PARTIAL:
                $response['message'] = 'The file was only partially uploaded.';
                break;
            case UPLOAD_ERR_NO_FILE:
                $response['message'] = 'No file was uploaded.';
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                $response['message'] = 'Missing a temporary folder on the server.';
                break;
            case UPLOAD_ERR_CANT_WRITE:
                $response['message'] = 'Failed to write file to disk.';
                break;
            case UPLOAD_ERR_EXTENSION:
                $response['message'] = 'File upload stopped by a PHP extension.';
                break;
            default:
                $response['message'] = 'Unknown upload error.';
        }
    } elseif (!is_uploaded_file($file['tmp_name'])) {
        $response['message'] = 'The uploaded file is not valid.';
    } else {
        // Check if uploaded file is an APK
        $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (strtolower($fileType) !== 'apk') {
            $response['message'] = 'Only APK files are allowed.';
        } else {
            // Delete all existing APK files in the folder
            $existingApks = glob($uploadDir . '*.apk');
            foreach ($existingApks as $apk) {
                unlink($apk);
            }

            if (is_writable($uploadDir)) {
                echo '✅ Directory is writable.';
            } else {
                echo '❌ Directory is NOT writable.';
            }

            // Move the uploaded file
            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                $response['status'] = 'success';
                $response['message'] = 'APK uploaded successfully as IMobileinsurance.apk';
            } else {
                //$response['message'] = 'Failed to move uploaded file.';
                 $error = error_get_last(); // Get system-level error
                 $systemError = isset($error['message']) ? $error['message'] : 'No system error message';
                 $response['message'] = 'Failed to move uploaded file. System says: ' . $systemError;
            }
        }
    }
} else {
    $response['message'] = 'No file uploaded.';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
