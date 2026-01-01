<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: dashboard.php"); exit; }

// 取得原始資料
$stmt = $pdo->prepare("SELECT * FROM crew WHERE id = ?");
$stmt->execute([$id]);
$crew = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE crew SET name=?, seaman_id=?, rank_title=?, nationality=?, phone=? WHERE id=?";
    $stmt= $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['seaman_id'], $_POST['rank_title'], $_POST['nationality'], $_POST['phone'], $id]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>編輯船員</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto shadow-sm" style="max-width: 600px;">
            <div class="card-header bg-primary text-white">編輯船員資料</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>姓名</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($crew['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>職級 (目前: <?= htmlspecialchars($crew['rank_title']) ?>)</label>
                        <select name="rank_title" class="form-select">
                            <option value="船長 (Captain)" <?= $crew['rank_title']=='船長 (Captain)'?'selected':'' ?>>船長 (Captain)</option>
                            <option value="大副 (Chief Officer)" <?= $crew['rank_title']=='大副 (Chief Officer)'?'selected':'' ?>>大副 (Chief Officer)</option>
                            <option value="輪機長 (Chief Engineer)" <?= $crew['rank_title']=='輪機長 (Chief Engineer)'?'selected':'' ?>>輪機長 (Chief Engineer)</option>
                            <option value="水手 (AB)" <?= $crew['rank_title']=='水手 (AB)'?'selected':'' ?>>水手 (AB)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>海員手冊 ID</label>
                        <input type="text" name="seaman_id" class="form-control" value="<?= htmlspecialchars($crew['seaman_id']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>國籍</label>
                        <input type="text" name="nationality" class="form-control" value="<?= htmlspecialchars($crew['nationality']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>電話</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($crew['phone']) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">更新資料</button>
                    <a href="dashboard.php" class="btn btn-secondary">取消</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>