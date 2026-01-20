<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Player</title>
    <link rel="stylesheet" href="../Style/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>
    <main>
        <nav class="main-menu">
            <div>
                <ul>
                    <img class="logo" src="../Image/logo.png" alt="">
                    <li class="nav-item active">
                        <a href="main.php">
                            <i class="fa fa-map nav-icon"></i>
                            <span class="nav-text">Discover</span>
                        </a>
                    </li>

                    <li class="nav-item">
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
                        <a href="../User/changepw.php">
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
                <div class="artists">
                    <h1>Featured Artists</h1>
                    <div class="artist-container containers">
                        <?php
                        require '../Connection/connection.php';
                        $artist = $conn->prepare('SELECT * FROM artist ORDER BY RAND()');
                        $artist->execute();
                        $result = $artist->get_result();
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()):
                                ?>
                                <div class="artist" data-id="<?php echo $row['music_id']; ?>"
                                    data-artist="<?php echo $row['artist']; ?>">
                                    <img src="data:image/jpeg;base64,<?php echo base64_encode($row['artist_image']) ?> "
                                        alt="" />
                                    <p><?php echo $row['artist']; ?></p>
                                </div>
                            <?php endwhile;
                        }
                        ?>
                    </div>
                </div>

                <div class="albums">
                    <h1>Popularly Song</h1>
                    <div class="album-container containers">
                        <?php
                        require '../Connection/connection.php';
                        $popularMusic = $conn->prepare('SELECT * FROM music WHERE numberofplay >= 5 ORDER BY numberofplay DESC');
                        $popularMusic->execute();
                        $result = $popularMusic->get_result();
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()):
                                ?>
                                <div class="album" data-id="<?php echo $row['music_id']; ?>"
                                    onclick="recordClickCount('<?= $row['music_id'] ?>')">
                                    <div class="album-frame">
                                        <img src="data:image/jpeg;base64,<?php echo base64_encode($row['music_image']) ?> "
                                            alt="" />
                                        <div class="overlay">
                                            <i class="fa-solid fa-play"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h2><?php echo $row['title']; ?></h2>
                                        <p><?php echo $row['artist']; ?></p>
                                    </div>
                                </div>
                            <?php endwhile;
                        }
                        ?>
                    </div>
                </div>

                <div class="favorites">
                    <h1>Your Favorites Song</h1>
                    <div class="favorite-container containers">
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
                                    <div class="favorite" data-id="<?php echo $row['music_id']; ?>"
                                        onclick="recordClickCount('<?= $row['music_id'] ?>')">
                                        <div class="favorite-frame">
                                            <img src="data:image/jpeg;base64,<?php echo base64_encode($row['music_image']) ?> "
                                                alt="" />
                                            <div class="overlay">
                                                <i class="fa-solid fa-play"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h2><?php echo $row['title']; ?></h2>
                                            <p><?php echo $row['artist']; ?></p>
                                        </div>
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
                    <h1>Playlists</h1>
                    <div class="song-container">
                        <?php
                        require '../Connection/connection.php';

                        // Query to fetch music data
                        $query = "SELECT * FROM music";
                        $result = $conn->query($query);

                        // Check if query was successful
                        if ($result):
                            // Loop through each music entry
                            while ($row = mysqli_fetch_assoc($result)):
                                $title = $row['title'];
                                $artist = $row['artist'];
                                $duration = $row['duration'];
                                $image = $row['music_image'];
                                ?>
                                <div class="song" data-id="<?php echo $row['music_id']; ?>"
                                    onclick="recordClickCount('<?= $row['music_id'] ?>')">
                                    <div class="song-img">
                                        <img src="data:audio/mpeg;base64,<?php echo base64_encode($image) ?>"
                                            alt="<?php echo $title; ?>" />
                                        <div class="overlay">
                                            <i class="fa-solid fa-play"></i>
                                        </div>
                                    </div>
                                    <div class="song-title">
                                        <h2><?php echo $title; ?></h2>
                                        <p><?php echo $artist; ?></p>
                                    </div>
                                    <span><?php echo $duration; ?></span>
                                </div>
                                <?php
                            endwhile;

                            // Free result set
                            mysqli_free_result($result);
                        else:
                            // Handle error if query fails
                            echo "Error: " . mysqli_error($connection);
                        endif;
                        $conn->close();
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
                                    $isInFavoriteDatabase = false; 
                                    if (isset($_SESSION['username'])) {
                                        
                                        $check_favorite = $conn->prepare('SELECT * FROM favorite WHERE music_id = ? AND username = ?');
                                        $check_favorite->bind_param('ss', $id, $_SESSION['username']);
                                        $check_favorite->execute();
                                        $check_favorite_result = $check_favorite->get_result();

                                        if ($check_favorite_result->num_rows > 0) {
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
                            </div>
                        </div> 
                    <?php endwhile; ?> 
                <?php endif; ?> 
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



    const playlistItems = document.querySelectorAll(".favorite");
    playlistItems.forEach((item) => {
        item.addEventListener("click", function () {
            const musicId = this.getAttribute("data-id");
            playMusic(musicId);
            updateFavoriteButton(musicId);
        });
    });
    const playlistItems2 = document.querySelectorAll(".album");
    playlistItems2.forEach((item) => {
        item.addEventListener("click", function () {
            const musicId = this.getAttribute("data-id");
            playMusic(musicId);
            updateFavoriteButton(musicId);
        });
    });
    const playlistItems3 = document.querySelectorAll(".song");
    playlistItems3.forEach((item) => {
        item.addEventListener("click", function () {
            const musicId = this.getAttribute("data-id");
            playMusic(musicId);
            updateFavoriteButton(musicId);
        });
    });
    const artist = document.querySelectorAll(".artist");
    artist.forEach((item) => {
        item.addEventListener("click", function () {
            const musicId = this.getAttribute("data-id");
            playMusicArtist(musicId);
            updateFavoriteButton(musicId);
        });
    });

    // Define a global variable to keep track of the current song index
    let currentSongIndex = -1;

    // Function to play the next song
    function playNextSong() {
        if (isRepeated) {
            // If repeat mode is on, play the current song again
            playMusic(playlistItems3[currentSongIndex].getAttribute('data-id'));
        } else {
            // If shuffle mode is on
            if (isShuffled) {
                // Play the next shuffled song
                currentPlaylistIndex = (currentPlaylistIndex + 1) % shuffledPlaylist.length;
                playMusic(shuffledPlaylist[currentPlaylistIndex].getAttribute('data-id'));
            } else {
                // Play the next song in normal mode
                currentSongIndex = (currentSongIndex + 1) % playlistItems3.length;
                playMusic(playlistItems3[currentSongIndex].getAttribute('data-id'));
            }
        }
    }

    // Function to play the previous song
    function playPreviousSong() {
        if (isRepeated) {
            // If repeat mode is on, play the current song again
            playMusic(playlistItems3[currentSongIndex].getAttribute('data-id'));
        } else {
            // If shuffle mode is on
            if (isShuffled) {
                // Play the previous shuffled song
                currentPlaylistIndex = (currentPlaylistIndex - 1 + shuffledPlaylist.length) % shuffledPlaylist.length;
                playMusic(shuffledPlaylist[currentPlaylistIndex].getAttribute('data-id'));
            } else {
                // Play the previous song in normal mode
                currentSongIndex = (currentSongIndex - 1 + playlistItems3.length) % playlistItems3.length;
                playMusic(playlistItems3[currentSongIndex].getAttribute('data-id'));
            }
        }
    }

    // Function to handle the end of the current song and play the next song
    function handleSongEnd() {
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
                currentSongIndex = Array.from(playlistItems3).findIndex(item => item.getAttribute("data-id") === musicId);
                shuffledPlaylist = shuffleArray(Array.from(document.querySelectorAll('.song-container .song')));
            }
        };
        xhr.send();
    }

    // Update the playMusic function to set the current song index when a song is played
    function playMusicArtist(musicId) {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "get_music_info.php?music_id=" + musicId, true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);
                console.log(xhr.responseText)
                updateMusicPlayerArtist(response);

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
        const playlistItems3 = document.querySelectorAll(".song");

        // Attach event listener to each playlist item
        playlistItems3.forEach((item) => {
            item.addEventListener("click", function () {
                const musicId = this.getAttribute("data-id");
                playMusic(musicId);
            });
        });

        // Add event listener for the end of the song
        song.addEventListener("ended", handleSongEnd);
    }

    // Update the updateMusicPlayer function to handle the end of the song
    function updateMusicPlayerArtist(musicInfo) {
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

        const artist = document.querySelectorAll(".artist");

        // Attach event listener to each playlist item
        artist.forEach((item) => {
            item.addEventListener("click", function () {
                const musicId = this.getAttribute("data-music_id");
                playMusicArtist(musicId);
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

    // Function to set up initial values when metadata of the audio file is loaded
    song.addEventListener("loadedmetadata", function () {
        // Set the maximum value of the progress bar to the duration of the music
        progress.max = song.duration;
        // Set the current value of the progress bar to the current time of the music
        progress.value = song.currentTime;
    });

    // Function to update progress bar and timer as the music plays
    song.addEventListener("timeupdate", function () {
        // Update progress bar
        progress.value = song.currentTime;

        // Update timer
        const currentTime = Math.floor(song.currentTime);
        const minutes = Math.floor(currentTime / 60);
        const seconds = currentTime % 60;
        const formattedTime = minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
        timer.textContent = formattedTime;
    });

    // Variables to control rotation of an image
    let rotating = false;
    let currentRotation = 0;
    let rotationInterval;

    // Function to start image rotation
    function startRotation() {
        if (!rotating) {
            rotating = true;
            rotationInterval = setInterval(rotateImage, 50);
        }
    }

    // Function to pause image rotation
    function pauseRotation() {
        clearInterval(rotationInterval);
        rotating = false;
    }

    // Function to rotate the image
    function rotateImage() {
        currentRotation += 1;
        rotatingImage.style.transform = `rotate(${currentRotation}deg)`;
    }

    // Function to play or pause the music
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

    // Event listener for play/pause button click
    playPauseButton.addEventListener("click", playPause);

    // Event listener for progress bar input
    progress.addEventListener("input", function () {
        song.currentTime = progress.value;
    });

    // Event listener for progress bar change
    progress.addEventListener("change", function () {
        song.play();
        controlIcon.classList.add("fa-pause");
        controlIcon.classList.remove("fa-play");
        startRotation();
    });

    // Get the music player element
    var musicPlayer = document.querySelector('.music-player');

    // Event listener for window scroll
    window.addEventListener('scroll', function () {
        // Get the scroll distance
        var scrollTop = window.scrollY || window.pageYOffset;

        // Calculate the vertical position of the player in the page
        var newPosition = scrollTop + window.innerHeight - musicPlayer.offsetHeight - 50;

        // Ensure the player does not exceed the top and bottom of the page
        newPosition = Math.max(0, newPosition);
        newPosition = Math.min(newPosition, document.body.offsetHeight - musicPlayer.offsetHeight);

        // Update the position of the music player
        musicPlayer.style.top = newPosition + 'px';
    });

    // Event listener for "Add to Favorite" button click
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

    // Function to record click count of a music
    function recordClickCount(music_id) {
        // Send AJAX request to the server to record the click count
        $.ajax({
            url: 'record_numberofplay.php',
            method: 'POST',
            data: { music_id: music_id },
            success: function (response) {
                console.log(response); // Optional: handle successful response
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText); // Optional: handle error response
            }
        });
    }

    // Shuffle Functionality
    const shuffleButton = document.querySelector('.control .fa-random');
    const shuffleIcon = document.getElementById('shuffleIcon');
    let isShuffled = false;
    let shuffledPlaylist = []; // Store shuffled playlist order
    let currentPlaylistIndex = 0; // Keep track of current song index in shuffled playlist

    // Event listener for shuffle button click
    shuffleButton.addEventListener('click', () => {
        // Toggle shuffle status
        isShuffled = !isShuffled;

        // Update UI
        if (isShuffled) {
            shuffleIcon.style.color = 'blue'; // Set icon color to blue
        } else {
            shuffleIcon.style.color = ''; // Restore original icon color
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
        // Check if shuffledPlaylist is properly initialized
        if (shuffledPlaylist.length > 0) {
            // Reset current playlist index and play the next random song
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

    // Event listener for repeat button click
    repeatButton.addEventListener('click', () => {
        // Toggle repeat status
        isRepeated = !isRepeated;

        // Update UI
        repeatButton.classList.toggle('active', isRepeated);

        if (isRepeated) {
            repeatIcon.style.color = 'blue'; // Set icon color to blue
        } else {
            repeatIcon.style.color = ''; // Restore original icon color
        }
    });

    // Volume Controls
    let audioSrc = document.getElementById("song");
    let volumeControls = document.getElementById("player-volume-controls");
    let volumeBar = document.getElementById("player-volume-bar");
    let volumeButton = document.getElementById("player-volume-button");
    volumeControls.addEventListener("click", handleVolumeControlsClick, false);
    volumeButton.addEventListener("click", handleVolumeButtonClick, false);

    // Function to handle volume controls click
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

    // Function to set volume
    function setVolume(newVolumePct) {
        if (newVolumePct < 3) {
            volumeBar.style.height = `0%`;
            setVolumeIcon(0);
            audioSrc.volume = 0;
        } else if (newVolumePct > 97) {
            volumeBar.style.height = `100%`;
            setVolumeIcon(100);
            audioSrc.volume = 1;
        } else {
            volumeBar.style.height = `${newVolumePct}%`;
            setVolumeIcon(newVolumePct);
            audioSrc.volume = newVolumePct / 100;
        }
    }

    // Function to set volume icon
    function setVolumeIcon(newVolumePct) {
        if (newVolumePct === 0)
            volumeButton.dataset.volume = "mute";
        else if (newVolumePct < 50)
            volumeButton.dataset.volume = "down";
        else
            volumeButton.dataset.volume = "up";
    }

    // Function to handle volume button click
    function handleVolumeButtonClick(event) {
        if (audioSrc.volume > 0) {
            volumeBar.dataset.unmuteVolume = audioSrc.volume * 100;
            setVolume(0);
            setVolumeIcon(0);
        } else {
            if (volumeBar.dataset.unmuteVolume) {
                setVolume(parseFloat(volumeBar.dataset.unmuteVolume));
                setVolumeIcon(parseFloat(volumeBar.dataset.unmuteVolume));
            } else {
                setVolume(100);
                setVolumeIcon(100);
            }
        }
    }

    // Variable to track if the mouse is held down
    let isMouseDown = false;

    // Event listener for mouse down
    volumeControls.addEventListener("mousedown", function (event) {
        isMouseDown = true;
        handleVolumeControlsClick(event);
    });

    // Event listener for mouse move
    volumeControls.addEventListener("mousemove", function (event) {
        if (isMouseDown) {
            handleVolumeControlsClick(event);
        }
    });

    // Event listener for mouse up
    window.addEventListener("mouseup", function () {
        isMouseDown = false;
    });


</script>