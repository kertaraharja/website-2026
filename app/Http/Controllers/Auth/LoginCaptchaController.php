<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LoginCaptchaController
{
    public function __invoke(Request $request): Response
    {
        $code = (string) random_int(10000, 99999);
        $request->session()->put('login_captcha', [
            'code' => $code,
            'expires' => now()->addMinutes(5)->timestamp,
        ]);

        $image = imagecreatetruecolor(180, 56);
        imagefill($image, 0, 0, imagecolorallocate($image, 236, 253, 245));
        $line = imagecolorallocate($image, 141, 205, 184);
        for ($i = 0; $i < 8; $i++) {
            imageline($image, 0, random_int(0, 55), 179, random_int(0, 55), $line);
        }
        foreach (str_split($code) as $index => $digit) {
            $glyph = imagecreatetruecolor(13, 19);
            $background = imagecolorallocate($glyph, 255, 255, 255);
            imagefill($glyph, 0, 0, $background);
            imagechar($glyph, 5, 2, 2, $digit, imagecolorallocate($glyph, 0, 74, 63));
            $glyph = imagerotate($glyph, random_int(-14, 14), $background);
            imagecolortransparent($glyph, $background);
            imagecopyresized($image, $glyph, 8 + $index * 33, random_int(1, 7), 0, 0, 32, 48, imagesx($glyph), imagesy($glyph));
        }

        ob_start();
        imagepng($image);

        return response(ob_get_clean(), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
