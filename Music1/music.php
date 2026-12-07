
<?php

header("Content-Type: application/json; charset=utf-8");

$folder = __DIR__ . "/Music/";
$webFolder = "Music/";

$songs = [];

if (is_dir($folder)) {

    $files = scandir($folder);

    foreach ($files as $file) {

        if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === "mp3") {

            $filename = pathinfo($file, PATHINFO_FILENAME);

            $songs[] = [
                "name" => $file,
                "title" => $filename,
                "artist" => "Artista desconocido",
                "url" => $webFolder . rawurlencode($file)
            ];
        }
    }
}

echo json_encode(
    $songs,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

?>
