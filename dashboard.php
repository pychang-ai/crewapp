<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
require 'db.php';

// 讀取所有船員資料
$stmt = $pdo->query("SELECT * FROM crew ORDER BY id DESC");
$crews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>船員名冊管理</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">🚢 海事人員管理系統</a>
            <a href="logout.php" class="btn btn-light btn-sm">登出</a>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>船員名冊 (Crew List)</h4>
            <a href="create.php" class="btn btn-success"><i class="bi bi-person-plus-fill"></i> 新增船員</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>姓名</th>
                            <th>職級 (Rank)</th>
                            <th>海員手冊 ID</th>
                            <th>國籍</th>
                            <th>電話</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($crews as $crew): ?>
                        <tr>
                            <td><?= $crew['id'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($crew['name']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($crew['rank_title']) ?></span></td>
                            <td><?= htmlspecialchars($crew['seaman_id']) ?></td>
                            <td><?= htmlspecialchars($crew['nationality']) ?></td>
                            <td><?= htmlspecialchars($crew['phone']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $crew['id'] ?>" class="btn btn-sm btn-outline-primary">編輯</a>
                                <a href="delete.php?id=<?= $crew['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('確定要刪除這位船員嗎？');">刪除</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>