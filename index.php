<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // 驗證密碼
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "帳號或密碼錯誤";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>海事人員管理系統 - 登入</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #f0f2f5; height: 100vh; display: flex; align-items: center; justify-content: center; }</style>
</head> 
<body>
    <div class="card shadow" style="width: 400px;">
        <div class="card-body p-5">
            <h3 class="text-center mb-4">海事人員管理</h3>
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>帳號</label>
                    <input type="text" name="username" class="form-control" required value="admin">
                </div>
                <div class="mb-3">
                    <label>密碼</label>
                    <input type="password" name="password" class="form-control" required placeholder="請輸入 1234">
                </div>
                <button type="submit" class="btn btn-primary w-100">登入系統</button>
            </form>
        </div>
    </div>
</body>
</html>