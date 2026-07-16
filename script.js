const SONG_IDS = ["song1", "song2"];

function likeSong(songID) {
    let likes = Number(localStorage.getItem(songID)) || 0;
    likes++;
    localStorage.setItem(songID, likes);

    const el = document.getElementById(songID + "-likes");
    if (el) {
        el.innerText = likes + " لایک";
    }

    if (songID === "song1") {
        const heroLikes = document.getElementById("hero-likes");
        if (heroLikes) {
            heroLikes.innerText = likes;
        }
    }
}

function loadLikes() {
    SONG_IDS.forEach(id => {
        let likes = Number(localStorage.getItem(id)) || 0;
        const el = document.getElementById(id + "-likes");
        if (el) {
            el.innerText = likes + " لایک";
        }
        if (id === "song1") {
            const heroLikes = document.getElementById("hero-likes");
            if (heroLikes) {
                heroLikes.innerText = likes;
            }
        }
    });
}

window.addEventListener("load", loadLikes);