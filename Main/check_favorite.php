<?php
session_start();
include '../Connection/connection.php';

if (isset($_POST['music_id'])) {
    $musicId = $_POST['music_id'];
    $username = $_SESSION['username']; // 假设你已经在其他地方验证了用户登录

    // 执行查询，检查音乐是否在用户的收藏列表中
    $checkFavoriteQuery = "SELECT * FROM favorite WHERE music_id = '$musicId' AND username = '$username'";
    $checkFavoriteResult = $conn->query($checkFavoriteQuery);

    if ($checkFavoriteResult->num_rows > 0) {
        // 如果音乐在收藏列表中，返回 'true'
        echo 'true';
    } else {
        // 如果音乐不在收藏列表中，返回 'false'
        echo 'false';
    }
}
?>