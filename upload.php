<?php
$title  = $_POST['title'];
$artist = $_POST['artist'];

$musicName = basename($_FILES["music"]["name"]);
$coverName = basename($_FILES["cover"]["name"]);

move_uploaded_file($_FILES["music"]["tmp_name"], "music/" . $musicName);
move_uploaded_file($_FILES["cover"]["tmp_name"], "covers/" . $coverName);

$jsonFile = "data/songs.json";
$data = json_decode(file_get_contents($jsonFile), true);

$key = strtolower(str_replace(" ", "", $title));

$data[$key] = [
    "title"   => $title,
    "artist"  => $artist,
    "file"    => $musicName,
    "cover"   => $coverName,
    "quality" => "320kbps",
    "format"  => "MP3"
];

file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

echo "<h2>آهنگ با موفقیت ثبت شد ✔</h2>";
echo "<a href='index.html'>بازگشت به سایت</a>";
?>