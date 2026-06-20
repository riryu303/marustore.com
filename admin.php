<?php
session_start();
$password = "admin1234";

if (isset($_POST['password']) && $_POST['password'] === $password) {
    $_SESSION['logged_in'] = true;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

$upload_dir = 'wp-content/uploads/custom/';
if (!is_dir($upload_dir)) {
    @mkdir($upload_dir, 0777, true);
}

$message = "";
if (isset($_FILES['image']) && isset($_SESSION['logged_in'])) {
    $file_name = basename($_FILES['image']['name']);
    $target_file = $upload_dir . $file_name;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        $message = "<div class='p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50'>อัปโหลดสำเร็จ: <b>$file_name</b></div>";
    } else {
        $message = "<div class='p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50'>อัปโหลดล้มเหลว</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการรูปภาพ - Poogun Puri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Prompt', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen p-8">

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 md:p-8">
        
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <h1 class="text-2xl font-bold text-gray-800">🖼️ ระบบอัปโหลดรูปภาพ</h1>
            <?php if (isset($_SESSION['logged_in'])): ?>
                <a href="?logout=1" class="text-sm text-red-500 hover:text-red-700 font-medium">🚪 ออกจากระบบ</a>
            <?php endif; ?>
        </div>

        <?php if (!isset($_SESSION['logged_in'])): ?>
            <div class="max-w-md mx-auto mt-10">
                <form method="post" class="bg-gray-50 p-6 rounded-lg border">
                    <h2 class="text-lg font-semibold mb-4 text-center">เข้าสู่ระบบ</h2>
                    <input type="password" name="password" placeholder="รหัสผ่าน" class="w-full p-3 border rounded mb-4 focus:ring-2 focus:ring-blue-400 outline-none" required>
                    <button type="submit" class="w-full bg-blue-600 text-white font-semibold p-3 rounded hover:bg-blue-700 transition">เข้าสู่ระบบ</button>
                </form>
            </div>
        <?php else: ?>
            
            <?= $message ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Upload Form -->
                <div class="md:col-span-1">
                    <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                        <h2 class="text-lg font-semibold text-blue-800 mb-4">อัปโหลดรูปใหม่</h2>
                        <form method="post" enctype="multipart/form-data" class="space-y-4">
                            <input type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700" required>
                            <button type="submit" class="w-full bg-blue-600 text-white font-medium p-2 rounded-lg hover:bg-blue-700 transition shadow-sm">⬆️ อัปโหลด</button>
                        </form>
                    </div>
                </div>

                <!-- Gallery -->
                <div class="md:col-span-2">
                    <h2 class="text-lg font-semibold text-gray-700 mb-4">คลังรูปภาพ (<?= $upload_dir ?>)</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <?php
                        if (is_dir($upload_dir)) {
                            $files = array_diff(scandir($upload_dir), array('.', '..'));
                            $files = array_filter($files, function($f) use ($upload_dir) { return !is_dir($upload_dir.$f); });
                            
                            if (empty($files)) {
                                echo "<p class='text-gray-500 col-span-full'>ยังไม่มีรูปภาพ</p>";
                            } else {
                                foreach ($files as $file) {
                                    $path = $upload_dir . $file;
                                    echo "
                                    <div class='group relative bg-gray-100 rounded-lg overflow-hidden border'>
                                        <img src='$path' class='w-full h-32 object-cover' alt='$file'>
                                        <div class='p-2 text-xs text-gray-600 truncate'>$file</div>
                                        <a href='$path' target='_blank' class='absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition flex items-center justify-center'>
                                            <span class='opacity-0 group-hover:opacity-100 bg-white text-gray-800 text-xs px-2 py-1 rounded shadow'>ดูรูปเต็ม</span>
                                        </a>
                                    </div>";
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>
</div>
</body>
</html>
