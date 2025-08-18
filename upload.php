<?php
if(!isset($_GET['client']) || !isset($_GET['name']) || !isset($_GET['num']))exit;
// 配置文件上传设置
$upload_dir = "./".$_GET['client']."/".$_GET['num']."-".$_GET['name']."/";  // 上传目录，确保有写入权限
$max_size = 100 * 1024 * 1024;  // 100MB

// 创建上传目录（如果不存在）
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// 检查是否有文件上传
if (empty($_FILES['file'])) {
    http_response_code(400);
    die("没有接收到文件");
}

$file = $_FILES['file'];

// 错误检查
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(500);
    die("上传错误: " . $file['error']);
}

// 文件大小检查
if ($file['size'] > $max_size) {
    http_response_code(413);
    die("文件大小超过限制");
}

// 安全处理文件名
$filename = basename($file['name']);
$target_path = $upload_dir . $filename;

// 移动上传的文件（覆盖已存在的文件）
if (move_uploaded_file($file['tmp_name'], $target_path)) {
    echo "succeed";
} else {
    http_response_code(500);
    echo "文件保存失败";
}