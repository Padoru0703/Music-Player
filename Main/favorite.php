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
                    <li class="nav-item">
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

                    <li class="nav-item active">
                        <a href="favorite.php">
                            <i class="fa fa-heart nav-icon"></i>
                            <span class="nav-text">Favorites</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="user-info">
                        <?php
                        session_start(); // Start the session
                    
                        // Check if the username is set in the session
                        if (isset($_SESSION['username'])) {
                            echo '<img src="../Image/user.gif" alt="user" />';
                            echo '<p>';
                            echo '<a class="user">' . $_SESSION['username'] . '</a>';
                            echo '</p>';
                        }
                        ?>
                    </div>

            <?php if (isset($_SESSION['username'])): ?>
                <ul>

                    <li class="nav-item">
                        <a href="#">
                            <i class="fa fa-user nav-icon"></i>
                            <span class="nav-text">Profile</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#">
                            <i class="fa fa-gear nav-icon"></i>
                            <span class="nav-text">Settings</span>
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
                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/c8feaa0f-6ae7-4c69-bb7d-4a11de76b4f5"
                                alt="" />
                            <p>Taylor Swift</p>
                        </div>

                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/bf80314e-5a02-4702-bb64-eae8c113c417"
                                alt="" />
                            <p>The Weeknd</p>
                        </div>

                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/e4576af8-0e84-4343-8f90-7a01acb9c8b7"
                                alt="" />
                            <p>Dua Lipa</p>
                        </div>

                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/d8eb2888-1e74-4117-82d7-833ad29e3cc1"
                                alt="" />
                            <p>Jimin</p>
                        </div>

                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/f23adc16-11d7-41dc-af6a-191e03a81603"
                                alt="" />
                            <p>Alicia Keys</p>
                        </div>

                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/f511c102-3217-4bea-bede-8be23b969bd8"
                                alt="" />
                            <p>Maroon 5</p>
                        </div>

                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/9a8bd237-b525-43e6-a37c-daaac39db8ce"
                                alt="" />
                            <p>Imagine Dragons</p>
                        </div>

                        <div class="artist">
                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/99452c85-26f4-4ccd-b439-7d1bd3875634"
                                alt="" />
                            <p>Billie Eilish</p>
                        </div>
                    </div>
                </div>

                <div class="albums">
                    <h1>Recommended Songs</h1>
                    <div class="album-container containers">
                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/74c4f0f9-d73e-4737-83fa-ea4afe392229"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Views</h2>
                                <p>Drake</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/d3a0bac0-fdb4-467e-bdf5-f3f415928f24"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Speak Now</h2>
                                <p>Taylor Swift</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/85521a12-cc46-4b9f-a742-21ba407ebd5e"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Born to Die</h2>
                                <p>Lana Del Rey</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/4e7bf466-7fa5-4dad-b628-5bca12833b64"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Endless Summer Vacation</h2>
                                <p>Miley Cyrus</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/f01f546a-7ab7-4e90-acb9-1c1e817b676d"
                                    alt="" />
                            </div>
                            <div>
                                <h2>The Dark Side of The Moon</h2>
                                <p>Pink Floyd</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="favorites">
                    <h1>Your Favorites Song</h1>
                    <div class="favorite-container containers">
                        <div class="favorite">
                            <div class="favorite-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/74c4f0f9-d73e-4737-83fa-ea4afe392229"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Views</h2>
                                <p>Drake</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/d3a0bac0-fdb4-467e-bdf5-f3f415928f24"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Speak Now</h2>
                                <p>Taylor Swift</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/85521a12-cc46-4b9f-a742-21ba407ebd5e"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Born to Die</h2>
                                <p>Lana Del Rey</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/4e7bf466-7fa5-4dad-b628-5bca12833b64"
                                    alt="" />
                            </div>
                            <div>
                                <h2>Endless Summer Vacation</h2>
                                <p>Miley Cyrus</p>
                            </div>
                        </div>

                        <div class="album">
                            <div class="album-frame">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/f01f546a-7ab7-4e90-acb9-1c1e817b676d"
                                    alt="" />
                            </div>
                            <div>
                                <h2>The Dark Side of The Moon</h2>
                                <p>Pink Floyd</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="right-content">
                <div class="recommended-songs">
                    <h1>Playlists</h1>
                    <div class="song-container">
                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/ea61baa7-9c4b-4f43-805e-81de5fc8aa2b"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Blank Space</h2>
                                <p>Taylor Swift</p>
                            </div>
                            <span>4:33</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/6f72f702-c049-46fe-af76-a3b188b9a909"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>One Dance</h2>
                                <p>Drake</p>
                            </div>
                            <span>4:03</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/ad2e664a-3ab9-4f30-933a-623e26999030"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Pawn It All</h2>
                                <p>Alicia Keys</p>
                            </div>
                            <span>3:10</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/666e065b-eb53-4320-a580-30e266370955"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Lose Control</h2>
                                <p>Teddy Swims</p>
                            </div>
                            <span>3:30</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/619ed17f-5df2-4d32-a419-78f120a1aa5c"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Be The One</h2>
                                <p>Dua Lipa</p>
                            </div>
                            <span>3:24</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/0ed3f51d-b769-4256-a4dd-8f35b12a1690"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Delicate</h2>
                                <p>Taylor Swift</p>
                            </div>
                            <span>3:54</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/33779e1a-55f9-402a-b004-002395d0fbf1"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Last Christmas</h2>
                                <p>Wham!</p>
                            </div>
                            <span>4:39</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/96bc0648-51f9-46ab-a426-766c6bc93d80"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Paradise</h2>
                                <p>Coldplay</p>
                            </div>
                            <span>4:20</span>
                        </div>

                        <div class="song">
                            <div class="song-img">
                                <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/885b67a7-1816-4235-9dd3-5d879a202728"
                                    alt="" />
                                <div class="overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </div>
                            <div class="song-title">
                                <h2>Easy On Me</h2>
                                <p>Adele</p>
                            </div>
                            <span>3:45</span>
                        </div>
                    </div>
                </div>

                <div class="music-player">
                    <div class="album-cover">
                        <img src="images/album-cover.png" id="rotatingImage" alt="" />
                        <span class="point"></span>
                    </div>

                    <h2>Redemption</h2>
                    <p>Besomorph & Coopex</p>

                    <audio id="song">
                        <source src="Besomorph-Coopex-Redemption.mp3" type="audio/mpeg" />
                    </audio>

                    <input type="range" value="0" id="progress" />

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
                </div>
            </div>
        </section>
    </main>
</body>

<script>
    const navItems = document.querySelectorAll(".nav-item");

    navItems.forEach((navItem, i) => {
        navItem.addEventListener("click", () => {
            navItems.forEach((item, j) => {
                item.className = "nav-item";
            });
            navItem.className = "nav-item active";
        });
    });

    const containers = document.querySelectorAll(".containers");

    containers.forEach((container) => {
        let isDragging = false;
        let startX;
        let scrollLeft;

        container.addEventListener("mousedown", (e) => {
            isDragging = true;
            startX = e.pageX - container.offsetLeft;
            scrollLeft = container.scrollLeft;
        });

        container.addEventListener("mousemove", (e) => {
            if (!isDragging) return;
            e.preventDefault();

            const x = e.pageX - container.offsetLeft;
            const step = (x - startX) * 0.6;
            container.scrollLeft = scrollLeft - step;
        });

        container.addEventListener("mouseup", () => {
            isDragging = false;
        });

        container.addEventListener("mouseleave", () => {
            isDragging = false;
        });
    });

    const progress = document.getElementById("progress");
    const song = document.getElementById("song");
    const controlIcon = document.getElementById("controlIcon");
    const playPauseButton = document.querySelector(".play-pause-btn");
    const forwardButton = document.querySelector(".controls button.forward");
    const backwardButton = document.querySelector(".controls button.backward");
    const rotatingImage = document.getElementById("rotatingImage");
    const songName = document.querySelector(".music-player h2");
    const artistName = document.querySelector(".music-player p");

    let rotating = false;
    let currentRotation = 0;
    let rotationInterval;

    const songs = [
        {
            title: "Redemption",
            name: "Besomorph & Coopex",
            source:
                "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Besomorph-Coopex-Redemption.mp3",
            cover:
                "https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/398875d0-9b9e-494a-8906-210aa3f777e0",
        },
        {
            title: "What's The Problem?",
            name: "OSKI",
            source:
                "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/OSKI-Whats-The-Problem.mp3",
            cover:
                "https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/810d1ddc-1168-4990-8d43-a0ffee21fb8c",
        },
        {
            title: "Control",
            name: "Unknown Brain x Rival",
            source:
                "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Unknown-BrainxRival-Control.mp3",
            cover:
                "https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/7bd23b84-d9b0-4604-a7e3-872157a37b61",
        },
    ];

    let currentSongIndex = 0;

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

    function updateSongInfo() {
        songName.textContent = songs[currentSongIndex].title;
        artistName.textContent = songs[currentSongIndex].name;
        song.src = songs[currentSongIndex].source;
        rotatingImage.src = songs[currentSongIndex].cover;

        song.addEventListener("loadeddata", function () { });
    }

    song.addEventListener("loadedmetadata", function () {
        progress.max = song.duration;
        progress.value = song.currentTime;
    });

    song.addEventListener("ended", function () {
        currentSongIndex = (currentSongIndex + 1) % songs.length;
        updateSongInfo();
        playPause();
    });

    song.addEventListener("timeupdate", function () {
        if (!song.paused) {
            progress.value = song.currentTime;
        }
    });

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

    forwardButton.addEventListener("click", function () {
        currentSongIndex = (currentSongIndex + 1) % songs.length;
        updateSongInfo();
        playPause();
    });

    backwardButton.addEventListener("click", function () {
        currentSongIndex = (currentSongIndex - 1 + songs.length) % songs.length;
        updateSongInfo();
        playPause();
    });

    updateSongInfo();


</script>