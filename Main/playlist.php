<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Player</title>
    <link rel="stylesheet" href="../Style/playlist.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>
    <main>
        <nav class="main-menu">
            <div>
                <ul>
                    <img class="logo" src="../Image/logo.png" alt="">
                    <li class="nav-item">
                        <a href="main.php">
                            <i class="fa fa-map nav-icon"></i>
                            <span class="nav-text">Discover</span>
                        </a>
                    </li>

                    <li class="nav-item active">
                        <a href="playlist.php">
                            <i class="fa fa-circle-play nav-icon"></i>
                            <span class="nav-text">Playlist</span>
                        </a>
                    </li>
                </ul>
            </div>

            <?php session_start();
            if (isset($_SESSION['username'])): ?>
                <ul>
                    <li class="nav-item">
                        <a href="#">
                            <i class="fa fa-user nav-icon"></i>
                            <span class="nav-text">Profile</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../User/logout.php">
                            <i class="fa fa-sign-out nav-icon"></i>
                            <span class="nav-text">Logout</span>
                        </a>
                    </li>
                </ul>
            <?php else: ?>
                <ul>
                    <li class="nav-item">
                        <a href="../User/login.php">
                            <i class="fa fa-sign-in nav-icon"></i>
                            <span class="nav-text">Login</span>
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </nav>

        <section class="content">
        <div class="left-content">
        <div class="search">
            <form id="search-form" method="GET" action="">
                <input type="search" id="search-input" name="search" placeholder="Search for items">
                <button type="submit">Search</button>
            </form>
        </div>
        <div class="playlists">
            <h1>Playlists</h1>
            <div class="playlist-container containers">
                <?php
                require '../Connection/connection.php';
                
                // Initialize the search term variable
                $searchTerm = '';
                
                // Check if the search form is submitted
                if (isset($_GET['search'])) {
                    $searchTerm = $_GET['search']; // Get the search term from the form

                    // Prepare the SQL query to fetch playlists based on the search term
                    if (!empty($searchTerm)) {
                        $query = $conn->prepare("SELECT * FROM music WHERE title LIKE ? OR artist LIKE ?");
                        $search = "%{$searchTerm}%";
                        $query->bind_param("ss", $search, $search);
                        $query->execute();
                        $result = $query->get_result();
                    }
                }

                // Display playlists based on the search results or all playlists if no search term is provided
                if (empty($searchTerm)) {
                    $query = $conn->prepare("SELECT * FROM music");
                    $query->execute();
                    $result = $query->get_result();
                }

                // Loop through each playlist entry
                while ($row = mysqli_fetch_assoc($result)):
                    $title = $row['title'];
                    $artist = $row['artist'];
                    $image = $row['music_image'];
                ?>
                <div class="playlist" data-id="<?php echo $row['music_id']; ?>"
                    onclick="recordClickCount('<?= $row['music_id'] ?>')">
                    <div class="playlist-frame">
                        <img src="data:audio/mpeg;base64,<?php echo base64_encode($image) ?>"
                            alt="<?php echo $title; ?>" />
                    </div>
                    <div>
                        <h2><?php echo $title; ?></h2>
                        <p><?php echo $artist; ?></p>
                    </div>
                </div>
                <?php endwhile; ?>

            </div>
        </div>
    </div>


            <div class="right-content">
                <div class="user-info">
                    <?php

                    // Check if the username is set in the session
                    if (isset($_SESSION['username'])) {
                        echo '<img src="../Image/user.gif" alt="user" />';
                        echo '<p>';
                        echo '<a class="user">' . $_SESSION['username'] . '</a>';
                        echo '</p>';
                    }
                    ?>
                </div>
                <div class="recommended-songs">
                    <h1>Favorites</h1>
                    <div class="song-container">
                        <?php
                        if (isset($_SESSION['username'])) {
                            require '../Connection/connection.php';
                            $favoriteMusic = $conn->prepare('SELECT DISTINCT p.*, r.music_id FROM music p 
                                            LEFT JOIN favorite r ON p.music_id = r.music_id
                                            WHERE r.username = ? GROUP BY p.music_id');
                            $favoriteMusic->bind_param('s', $_SESSION['username']);
                            $favoriteMusic->execute();
                            $result = $favoriteMusic->get_result();
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()):
                                    ?>
                                    <div class="song" data-id="<?php echo $row['music_id']; ?>"
                                        onclick="recordClickCount('<?= $row['music_id'] ?>')">
                                        <div class="song-img">
                                            <img src="data:image/jpeg;base64,<?php echo base64_encode($row['music_image']) ?> "
                                                alt="" />
                                            <div class="overlay">
                                                <i class="fa-solid fa-play"></i>
                                            </div>
                                        </div>
                                        <div class="song-title">
                                            <h2><?php echo $row['title']; ?></h2>
                                            <p><?php echo $row['artist']; ?></p>
                                        </div>
                                        <span><?php echo $row['duration']; ?></span>
                                    </div>
                                <?php endwhile;
                            } else {
                                // Display message if there are no favorite products
                                echo '<p>Add something you like!</p>';
                            }
                        } else {
                            // Display sign-in prompt if the user is not logged in
                            echo '<p>Please sign in to view your favorite products.</p>';
                        }
                        ?>
                    </div>
                </div>

                <div class="music-player">
                    <div class="album-cover">
                        <?php
                        require '../Connection/connection.php';

                        // Query to fetch music data
                        $query = "SELECT * FROM music WHERE music_id = 'm001' ";
                        $result = $conn->query($query);

                        // Check if query was successful
                        if ($result):
                            // Loop through each music entry
                            while ($row = mysqli_fetch_assoc($result)):
                                $id = $row['music_id'];
                                $title = $row['title'];
                                $artist = $row['artist'];
                                $image = $row['music_image'];
                                $music = $row['music'];
                                $duration = $row['duration'];
                                ?>
                                <form action="" class="favorite">
                                    <input type="hidden" id="music_id" class="music_id" value="<?= $row['music_id'] ?>">
                                    <?php
                                    $isInFavoriteDatabase = false; // 默认情况下产品不在收藏夹数据库中
                                    if (isset($_SESSION['username'])) {
                                        // 在这里执行查询以检查产品是否在收藏夹数据库中
                                        $check_favorite = $conn->prepare('SELECT * FROM favorite WHERE music_id = ? AND username = ?');
                                        $check_favorite->bind_param('ss', $id, $_SESSION['username']);
                                        $check_favorite->execute();
                                        $check_favorite_result = $check_favorite->get_result();

                                        if ($check_favorite_result->num_rows > 0) {
                                            // 产品在收藏夹数据库中
                                            $isInFavoriteDatabase = true;
                                        }
                                    }
                                    ?>
                                    <button class="add-to-favourite-btn">
                                        <img class="heart-icon"
                                            src="../Image/heart<?= ($isInFavoriteDatabase ? '1' : '') ?>.png" height="30">
                                    </button>
                                </form>
                                <img src="data:image/jpeg;base64,<?php echo base64_encode($image); ?>" id="rotatingImage"
                                    alt="" />
                                <span class="point"></span>
                            </div>

                            <h2 id="songName"><?php echo $title; ?></h2>
                            <p><?php echo $artist; ?></p>

                            <audio id="song">
                                <source src="data:audio/mpeg;base64,<?php echo base64_encode($music); ?>" type="audio/mpeg" />
                            </audio>

                            <input type="range" value="0" id="progress" />
                            <div class="timebar">
                                <span id="timer">0:00</span>
                                <span id="duration"><?php echo $duration; ?></span>
                            </div>

                            <div class="controls">
                                <button class="backward">
                                    <i class="fa fa-backward"></i>
                                </button>
                                <button class="play-pause-btn">
                                    <i class="fa fa-play" id="controlIcon"></i>
                                </button>
                                <button class="forward">
                                    <i class="fa fa-forward"></i>
                                </button>
                            </div>
                            <div class="control">
                                <button class="shuffle">
                                    <i id="shuffleIcon" class="fa fa-random"></i>
                                </button>
                                <button class="repeat">
                                    <i id="repeatIcon" class="fa fa-repeat"></i>
                                </button>
                                <div class="audio-player-volume">
                                    <button type="button" id="player-volume-button" class="audio-player-volume-button"
                                        data-volume="up">
                                        <i class="fa fa-volume-up volume"></i>
                                        <i class="fa fa-volume-down volume-down"></i>
                                        <i class="fa fa-volume-mute volume-mute"></i>
                                    </button>
                                    <div class="volume-bar-container">
                                        <div class="volume-bar-track" id="player-volume-controls">
                                            <div class="volume-bar-percent" id="player-volume-bar" style="height: 100%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- This closing div might be missing -->
                        <?php endwhile; ?> <!-- Ensure this closes the while loop -->
                    <?php endif; ?> <!-- Ensure this closes the if statement -->

                </div>
        </section>
    </main>
</body>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/smooth-scroll/16.1.3/smooth-scroll.min.js"></script>


<script>
    const progress = document.getElementById("progress");
    const controlIcon = document.getElementById("controlIcon");
    const playPauseButton = document.querySelector(".play-pause-btn");
    const forwardButton = document.querySelector(".controls button.forward");
    const backwardButton = document.querySelector(".controls button.backward");
    const song = document.getElementById("song");
    const rotatingImage = document.getElementById("rotatingImage");
    const songName = document.getElementById("songName");
    const artistName = document.querySelector(".music-player p");
    const music_id = document.getElementById("music_id");


    const playlistItems = document.querySelectorAll(".playlist-container .playlist");
    playlistItems.forEach((item) => {
        item.addEventListener("click", function () {
            const musicId = this.getAttribute("data-id");
            playMusic(musicId);
            updateFavoriteButton(musicId);
        });
    });
    // Add event listener to each song in the favorite list
    const favoriteSongs = document.querySelectorAll(".recommended-songs .song");
    favoriteSongs.forEach((item) => {
        item.addEventListener("click", function (event) {
            const musicId = this.getAttribute("data-id");
            playMusic(musicId);
            updateFavoriteButton(musicId);
        });
    });

    // Define a global variable to keep track of the current song index
    let currentSongIndex = -1;

    // Function to play the next song
    function playNextSong() {
        if (isRepeated) {
            // 如果是重复模式，播放当前歌曲
            playMusic(playlistItems[currentSongIndex].getAttribute('data-id'));
        } else {
            // 如果是 shuffle 模式
            if (isShuffled) {
                // 播放下一首已经洗牌过的歌曲
                currentPlaylistIndex = (currentPlaylistIndex + 1) % shuffledPlaylist.length;
                playMusic(shuffledPlaylist[currentPlaylistIndex].getAttribute('data-id'));
            } else {
                // 正常模式下，播放下一首歌曲
                currentSongIndex = (currentSongIndex + 1) % playlistItems.length;
                playMusic(playlistItems[currentSongIndex].getAttribute('data-id'));
            }
        }
    }

    // Function to play the previous song
    function playPreviousSong() {
        if (isRepeated) {
            // 如果是重复模式，播放当前歌曲
            playMusic(playlistItems[currentSongIndex].getAttribute('data-id'));
        } else {
            // 如果是 shuffle 模式
            if (isShuffled) {
                // 播放上一首已经洗牌过的歌曲
                currentPlaylistIndex = (currentPlaylistIndex - 1 + shuffledPlaylist.length) % shuffledPlaylist.length;
                playMusic(shuffledPlaylist[currentPlaylistIndex].getAttribute('data-id'));
            } else {
                // 正常模式下，播放上一首歌曲
                currentSongIndex = (currentSongIndex - 1 + playlistItems.length) % playlistItems.length;
                playMusic(playlistItems[currentSongIndex].getAttribute('data-id'));
            }
        }
    }


    // Function to handle the end of the current song and play the next song
    function handleSongEnd() {
        // 根据当前播放模式来选择下一步操作
        if (isShuffled) {
            handleShuffledSongEnd();
        } else {
            playNextSong();
        }
    }
    song.addEventListener("ended", handleSongEnd);

    // Attach event listeners to the next and previous buttons
    forwardButton.addEventListener("click", playNextSong);
    backwardButton.addEventListener("click", playPreviousSong);

    // Update the playMusic function to set the current song index when a song is played
    function playMusic(musicId) {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "get_music_info.php?music_id=" + musicId, true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);
                console.log(xhr.responseText)
                updateMusicPlayer(response);
                // Update the current song index
                currentSongIndex = Array.from(playlistItems).findIndex(item => item.getAttribute("data-id") === musicId);
                shuffledPlaylist = shuffleArray(Array.from(document.querySelectorAll('.playlist-container .playlist')));
            }
        };
        xhr.send();
    }

    // Update the updateMusicPlayer function to handle the end of the song
    function updateMusicPlayer(musicInfo) {
        const duration = document.getElementById("duration");

        music_id.value = musicInfo.music_id;
        songName.textContent = musicInfo.title;
        artistName.textContent = musicInfo.artist;
        song.src = musicInfo.source;
        rotatingImage.src = musicInfo.cover;
        duration.textContent = musicInfo.duration;

        updateFavoriteButton(musicInfo.music_id);
        song.play();
        controlIcon.classList.add("fa-pause");
        controlIcon.classList.remove("fa-play");
        startRotation();
        song.addEventListener("loadeddata", function () { });

        // Fetch playlist items
        const playlistItems = document.querySelectorAll(".playlist");

        // Attach event listener to each playlist item
        playlistItems.forEach((item) => {
            item.addEventListener("click", function () {
                const musicId = this.getAttribute("data-id");
                playMusic(musicId);
            });
        });

        // Add event listener for the end of the song
        song.addEventListener("ended", handleSongEnd);
    }

    // Function to update the favorite button
    function updateFavoriteButton(musicId) {
        $.ajax({
            url: 'check_favorite.php', // URL to the PHP file that checks if the music is in favorites
            method: 'post',
            data: {
                music_id: musicId
            },
            success: function (response) {
                $('.heart-icon').each(function () {
                    if (response.trim() === 'true') { // 使用trim()函数去除可能的空白字符
                        $(this).attr('src', '../Image/heart1.png');
                    } else {
                        $(this).attr('src', '../Image/heart.png');
                    }
                });
            }
        });
    }


    // 在设置进度条最大值之前监听 loadedmetadata 事件
    song.addEventListener("loadedmetadata", function () {
        // 设置进度条的最大值为音乐的持续时间
        progress.max = song.duration;
        progress.value = song.currentTime; // 设置进度条的当前值为音乐的当前时间
    });


    // 更新进度条和计时器
    song.addEventListener("timeupdate", function () {
        // 更新进度条的当前值为音乐的当前时间
        progress.value = song.currentTime;

        // 更新计时器
        const currentTime = Math.floor(song.currentTime);
        const minutes = Math.floor(currentTime / 60);
        const seconds = currentTime % 60;
        const formattedTime = minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
        timer.textContent = formattedTime;
    });



    let rotating = false;
    let currentRotation = 0;
    let rotationInterval;

    function startRotation() {
        if (!rotating) {
            rotating = true;
            rotationInterval = setInterval(rotateImage, 50);
        }
    }

    function pauseRotation() {
        clearInterval(rotationInterval);
        rotating = false;
    }

    function rotateImage() {
        currentRotation += 1;
        rotatingImage.style.transform = `rotate(${currentRotation}deg)`;
    }

    function playPause() {
        if (song.paused) {
            song.play();
            controlIcon.classList.add("fa-pause");
            controlIcon.classList.remove("fa-play");
            startRotation();
        } else {
            song.pause();
            controlIcon.classList.remove("fa-pause");
            controlIcon.classList.add("fa-play");
            pauseRotation();
        }
    }

    playPauseButton.addEventListener("click", playPause);

    progress.addEventListener("input", function () {
        song.currentTime = progress.value;
    });

    progress.addEventListener("change", function () {
        song.play();
        controlIcon.classList.add("fa-pause");
        controlIcon.classList.remove("fa-play");
        startRotation();
    });




    // 获取音乐播放器元素
    var musicPlayer = document.querySelector('.music-player');

    window.addEventListener('scroll', function () {
        // 获取滚动距离
        var scrollTop = window.scrollY || window.pageYOffset;

        // 计算播放器应该在页面中的垂直位置
        var newPosition = scrollTop + window.innerHeight - musicPlayer.offsetHeight - 50; // 20 是一个调整值，可根据需要调整

        // 确保播放器不会超出页面的顶部和底部
        newPosition = Math.max(0, newPosition); // 不小于0
        newPosition = Math.min(newPosition, document.body.offsetHeight - musicPlayer.offsetHeight); // 不超过页面底部

        // 更新音乐播放器的位置
        musicPlayer.style.top = newPosition + 'px';
    });

    //add to favorite button
    $('.add-to-favourite-btn').click(function (e) {
        e.preventDefault();
        var music_id = $(".music_id").val();

        // Send data to server using AJAX
        $.ajax({
            url: 'toggle_favorite.php',
            method: 'post',
            data: {
                music_id: music_id
            },
            success: function (response) {
                console.log(response);
                alert(response);
                var scrollPosition = window.scrollY;
                location.reload(true);
                if (response === 'added') {
                    alert('Music added to favorites!');
                } else if (response === 'removed') {
                    alert('Music removed from favorites!');
                } else if (response === 'not_logged_in') {
                    alert('You need to log in to add music to favorites.');
                    // You might redirect the user to the login page here
                }
            }
        });
    });

    function recordClickCount(music_id) {
        // 发送 AJAX 请求到服务器端，记录点击次数
        $.ajax({
            url: 'record_numberofplay.php',
            method: 'POST',
            data: { music_id: music_id },
            success: function (response) {
                console.log(response); // 可选：处理成功响应
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText); // 可选：处理错误响应
            }
        });
    }


    // Shuffle Functionality
    const shuffleButton = document.querySelector('.control .fa-random');
    const shuffleIcon = document.getElementById('shuffleIcon');
    let isShuffled = false;
    let shuffledPlaylist = []; // Store shuffled playlist order
    let currentPlaylistIndex = 0; // Keep track of current song index in shuffled playlist

    shuffleButton.addEventListener('click', () => {
        // Toggle shuffle status
        isShuffled = !isShuffled;

        // Update UI (e.g., change button color or icon)
        if (isShuffled) {
            shuffleIcon.style.color = 'blue'; // 设置图标颜色为蓝色
        } else {
            shuffleIcon.style.color = ''; // 恢复图标原有的颜色
        }
    });

    // Function to shuffle an array
    function shuffleArray(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
    }

    // Function to handle the end of the current song in shuffled mode
    function handleShuffledSongEnd() {
        // 检查 shuffledPlaylist 是否已正确初始化
        if (shuffledPlaylist.length > 0) {
            // 重置当前播放索引并播放下一首随机歌曲
            currentPlaylistIndex = (currentPlaylistIndex + 1) % shuffledPlaylist.length;
            playMusic(shuffledPlaylist[currentPlaylistIndex].getAttribute('data-id'));
        } else {
            console.error("shuffledPlaylist is not initialized properly.");
        }
    }

    // Repeat Functionality
    const repeatButton = document.querySelector('.control .fa-repeat');
    const repeatIcon = document.getElementById('repeatIcon');
    let isRepeated = false;

    repeatButton.addEventListener('click', () => {
        // Toggle repeat status
        isRepeated = !isRepeated;
        // Update UI (e.g., change button color or icon)
        repeatButton.classList.toggle('active', isRepeated);

        if (isRepeated) {
            repeatIcon.style.color = 'blue'; // 设置图标颜色为蓝色
        } else {
            repeatIcon.style.color = ''; // 恢复图标原有的颜色
        }
    });

    let audioSrc = document.getElementById("song");
    let volumeControls = document.getElementById("player-volume-controls");
    let volumeBar = document.getElementById("player-volume-bar");
    let volumeButton = document.getElementById("player-volume-button");
    volumeControls.addEventListener("click", handleVolumeControlsClick, false);
    volumeButton.addEventListener("click", handleVolumeButtonClick, false);

    function handleVolumeControlsClick(event) {

        let TRACK_HEIGHT = 124;

        if (event.target === volumeBar) {
            let barHeightDecimal = parseFloat(volumeBar.style.height) / 100;
            let barHeightTotal = barHeightDecimal * TRACK_HEIGHT;
            let clickOffsetPx = barHeightTotal - event.offsetY;
            let newBarPct = clickOffsetPx / TRACK_HEIGHT * 100;
            setVolume(newBarPct);

        } else if (event.target === volumeControls) {

            let newPct = (((TRACK_HEIGHT - event.offsetY) / TRACK_HEIGHT) * 100);
            setVolume(newPct);

        }
    }

    function setVolume(newVolumePct) {
        if (newVolumePct < 3) {
            // user probably trying to mute volume, so set vol to 0
            volumeBar.style.height = `0%`;
            setVolumeIcon(0);
            audioSrc.volume = 0;
        } else if (newVolumePct > 97) {
            // user probably trying to max volume, so set vol to 100
            volumeBar.style.height = `100%`;
            setVolumeIcon(100);
            audioSrc.volume = 1;
        } else {
            volumeBar.style.height = `${newVolumePct}%`;
            setVolumeIcon(newVolumePct);
            audioSrc.volume = newVolumePct / 100;
        }
    }

    function setVolumeIcon(newVolumePct) {
        if (newVolumePct === 0)
            volumeButton.dataset.volume = "mute";
        else if (newVolumePct < 50)
            volumeButton.dataset.volume = "down";
        else
            volumeButton.dataset.volume = "up";
    }

    function handleVolumeButtonClick(event) {
        if (audioSrc.volume > 0) {
            volumeBar.dataset.unmuteVolume = audioSrc.volume * 100;
            setVolume(0);
            setVolumeIcon(0); // 添加这行代码
        } else {
            if (volumeBar.dataset.unmuteVolume) {
                setVolume(parseFloat(volumeBar.dataset.unmuteVolume));
                setVolumeIcon(parseFloat(volumeBar.dataset.unmuteVolume)); // 添加这行代码
            } else {
                setVolume(100);
                setVolumeIcon(100); // 添加这行代码
            }
        }
    }


    // 定义变量来跟踪用户是否按住鼠标左键
    let isMouseDown = false;

    // 添加鼠标按下事件监听器
    volumeControls.addEventListener("mousedown", function (event) {
        isMouseDown = true;
        handleVolumeControlsClick(event);
    });

    // 添加鼠标移动事件监听器
    volumeControls.addEventListener("mousemove", function (event) {
        if (isMouseDown) {
            handleVolumeControlsClick(event);
        }
    });

    // 添加鼠标释放事件监听器
    window.addEventListener("mouseup", function () {
        isMouseDown = false;
    });


</script>