<?php

session_start();

function generateRandomString($length = 5) {

    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $randomString;
}


$captchaText = generateRandomString(5);
$_SESSION['captcha_code'] = $captchaText;


$backgroundImage = 'noise.jpg';

if (!file_exists($backgroundImage)) {

    $image = imagecreatetruecolor(250, 80);
    $bgColor = imagecolorallocate($image, 240, 240, 240);
    imagefill($image, 0, 0, $bgColor);
} else {
    $image = imagecreatefromjpeg($backgroundImage);
}

$imageWidth = imagesx($image);
$imageHeight = imagesy($image);

$fontPath = 'C:/Windows/Fonts/arial.ttf';

if (!file_exists($fontPath)) {
    $fontPath = 'C:/Windows/Fonts/calibri.ttf';
}


if (!file_exists($fontPath)) {
    $x = 10;
    for ($i = 0; $i < strlen($captchaText); $i++) {
        $color = imagecolorallocate($image, rand(0, 100), rand(0, 100), rand(0, 100));
        imagestring($image, 5, $x, 30, $captchaText[$i], $color);
        $x += 40;
    }
} else {
    
    $startX = 20; 
    $spacing = 40; 
    
   
    for ($i = 0; $i < strlen($captchaText); $i++) {
       
        $fontSize = rand(18, 30);
        
      
        $angle = rand(-15, 15);
        
      
        $textColor = imagecolorallocate($image, rand(0, 100), rand(0, 100), rand(0, 100));
        
      
        $x = $startX + ($i * $spacing);
        
        
        $y = ($imageHeight / 2) + rand(-10, 10);
        
      
        imagettftext($image, $fontSize, $angle, $x, $y, $textColor, $fontPath, $captchaText[$i]);
    }
}

for ($i = 0; $i < 50; $i++) {
    $noiseColor = imagecolorallocate($image, rand(150, 255), rand(150, 255), rand(150, 255));
    imagesetpixel($image, rand(0, $imageWidth), rand(0, $imageHeight), $noiseColor);
}


for ($i = 0; $i < 3; $i++) {
    $lineColor = imagecolorallocate($image, rand(100, 200), rand(100, 200), rand(100, 200));
    imageline($image, rand(0, $imageWidth), rand(0, $imageHeight), 
              rand(0, $imageWidth), rand(0, $imageHeight), $lineColor);
}


header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');


imagejpeg($image, null, 90);


imagedestroy($image);
?>
