<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 获取产品代码
    $music_id = $_POST['music_id'];

    // 在数据库中增加点击次数
    include '../Connection/connection.php'; // 包含数据库连接文件

    $update_NumberofView_query = $conn->prepare('UPDATE music SET numberofplay = numberofplay + 1 WHERE music_id = ?');
    $update_NumberofView_query->bind_param('s', $music_id);
    $update_NumberofView_query->execute();
    
}
?>