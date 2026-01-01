<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO crew (name, seaman_id, rank_title, nationality, phone) VALUES (?, ?, ?, ?, ?)";
    $stmt= $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['seaman_id'], $_POST['rank_title'], $_POST['nationality'], $_POST['phone']]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>新增船員</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto shadow-sm" style="max-width: 600px;">
            <div class="card-header bg-success text-white">新增船員資料</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>姓名</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label>海員手冊 ID</label>
                            <input type="text" name="seaman_id" class="form-control" required>
                        </div>
                        <div class="col">
                            <label>職級</label>
                            <select name="rank_title" class="form-select">
                                <option value="船長 (Captain)">船長 (Captain)</option>
                                <option value="大副 (Chief Officer)">大副 (Chief Officer)</option>
                                <option value="輪機長 (Chief Engineer)">輪機長 (Chief Engineer)</option>
                                <option value="水手 (AB)">水手 (AB)</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label>國籍</label>
                            <input type="text" name="nationality" class="form-control" required>
                        </div>
                        <div class="col">
                            <label>電話</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">儲存資料</button>
                    <a href="dashboard.php" class="btn btn-secondary">取消</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>