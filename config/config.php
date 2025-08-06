<?php
/**
 * โหลดการตั้งค่าจากไฟล์ .env
 * ฟังก์ชันนี้จะอ่านไฟล์ .env และตั้งค่าตัวแปร environment
 */
function loadEnv($path) {
    if (!file_exists($path)) {
        throw new Exception(".env file not found at: " . $path);
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // ข้ามบรรทัดที่เป็น comment
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // แยกชื่อตัวแปรและค่า
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        
        // ลบ quotes ถ้ามี
        if (preg_match('/^"(.*)"$/', $value, $matches)) {
            $value = $matches[1];
        } elseif (preg_match('/^\'(.*)\'\$/', $value, $matches)) {
            $value = $matches[1];
        }
        
        // ตั้งค่า environment variable
        $_ENV[$name] = $value;
        putenv("$name=$value");
    }
}

/**
 * ดึงค่า environment variable
 * @param string $key ชื่อตัวแปร
 * @param mixed $default ค่าเริ่มต้นถ้าไม่พบตัวแปร
 * @return mixed
 */
function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return isset($_ENV[$key]) ? $_ENV[$key] : $default;
    }
    return $value;
}

// โหลดไฟล์ .env
try {
    loadEnv(__DIR__ . '/../.env');
} catch (Exception $e) {
    die('Error loading .env file: ' . $e->getMessage());
}
?>