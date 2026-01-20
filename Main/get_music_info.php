<?php
// 这是一个简化的示例，实际中你需要根据自己的数据库结构和连接方式来处理请求

// 连接数据库
require '../Connection/connection.php';

// 确保通过GET请求接收到音乐ID
if (isset($_GET['music_id'])) {
    $music_id = $_GET['music_id'];

    // 查询数据库以获取所选音乐的信息
    $sql = "SELECT music_id,title, artist, music, music_image,duration FROM music WHERE music_id = ?";
    
    // 使用预处理语句
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $music_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // 绑定结果
        $stmt->bind_result($music_id,$title, $artist, $music, $music_image,$duration);
        $stmt->fetch();

        // 构造音乐信息的关联数组
        $musicInfo = array(
            'music_id' => $music_id,
            'title' => $title,
            'artist' => $artist,
            // 以 base64 编码将 LONGBLOB 数据转换为可在 JSON 中传输的字符串
            'source' => 'data:audio/mpeg;base64,' . base64_encode($music),
            'cover' => 'data:image/jpeg;base64,' . base64_encode($music_image),
            'duration' => $duration

        );

        // 将音乐信息以JSON格式返回
        header('Content-Type: application/json');
        echo json_encode($musicInfo);
    }
}
?>
