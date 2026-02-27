<?php

$width = 250;
$height = 80;

$image = imagecreatetruecolor($width, $height);

$bgColor = imagecolorallocate($image, 240, 240, 240);
imagefill($image, 0, 0, $bgColor);

for ($i = 0; $i < 3000; $i++) {
    $noiseColor = imagecolorallocate($image, rand(200, 255), rand(200, 255), rand(200, 255));
    imagesetpixel($image, rand(0, $width - 1), rand(0, $height - 1), $noiseColor);
}

for ($i = 0; $i < 1000; $i++) {
    $darkNoiseColor = imagecolorallocate($image, rand(150, 200), rand(150, 200), rand(150, 200));
    imagesetpixel($image, rand(0, $width - 1), rand(0, $height - 1), $darkNoiseColor);
}

for ($i = 0; $i < 5; $i++) {
    $lineColor = imagecolorallocate($image, rand(180, 220), rand(180, 220), rand(180, 220));
    imageline($image, rand(0, $width), rand(0, $height), 
              rand(0, $width), rand(0, $height), $lineColor);
}


for ($i = 0; $i < 3; $i++) {
    $waveColor = imagecolorallocate($image, rand(200, 230), rand(200, 230), rand(200, 230));
    for ($x = 0; $x < $width; $x++) {
        $y = $height / 2 + sin($x / 10 + $i) * 10;
        imagesetpixel($image, $x, (int)$y, $waveColor);
    }
}

$result = imagejpeg($image, 'noise.jpg', 85);


imagedestroy($image);

if ($result) {
    echo "Изображение noise.jpg успешно создано!\n";
    echo "Размер: {$width}x{$height} пикселей\n";
    echo "Расположение: " . realpath('noise.jpg') . "\n";
} else {
    echo "Ошибка при создании изображения!\n";
}
?>
