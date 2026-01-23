<?php

$inicio  = (int)$_POST['comeca'];
$duracao = (int)$_POST['duracao'];
$total   = $inicio + $duracao;

$img   = $_FILES['imagem'];
$audio = $_FILES['audio'];
$leg   = $_FILES['legenda'];

$imgPath   = "uploads/" . uniqid() . "_" . basename($img['name']);
$audioPath = "uploads/" . uniqid() . "_" . basename($audio['name']);
$legPath   = "uploads/" . uniqid() . "_" . basename($leg['name']);

move_uploaded_file($img['tmp_name'], $imgPath);
move_uploaded_file($audio['tmp_name'], $audioPath);
move_uploaded_file($leg['tmp_name'], $legPath);

$out = "out/video_" . time() . ".mp4";

$cmd = "ffmpeg -y -loop 1 -t $total -i " . escapeshellarg($imgPath) . " -i " . escapeshellarg($audioPath) . " -ss $inicio "
     . "-filter_complex \"[0:v]scale=1080:1920:force_original_aspect_ratio=increase,crop=1080:1920,"
     . "eq=contrast=1.05:brightness=0.02,hue=s=1.05:h=5,fade=t=in:st=$inicio:d=3[edit];"
     . "[edit]subtitles=" . escapeshellarg($legPath) . ":fontsdir=fonts[outv]\" "
     . "-map \"[outv]\" -map 1:a -t $duracao -c:v libx264 -pix_fmt yuv420p \"$out\" "
     . "-progress pipe:1 -nostats 2>&1";



header('Content-Type: application/json');
echo json_encode([
    'cmd'   => $cmd,
    'total' => $total,
    'out'   => $out
]);
