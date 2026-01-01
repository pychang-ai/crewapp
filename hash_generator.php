<?php
// 生成密碼 '1234' 的雜湊值
$hashedPassword = password_hash('1234', PASSWORD_DEFAULT);
echo "密碼 '1234' 的雜湊值為:\n";
echo $hashedPassword;
?>
