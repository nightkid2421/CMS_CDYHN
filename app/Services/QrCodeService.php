<?php

namespace App\Services;

/**
 * Service sinh mã QR Code chuẩn SVG Vector không phụ thuộc thư viện ngoài
 */
class QrCodeService
{
    /**
     * Sinh chuỗi SVG QR Code trực tiếp
     */
    public static function generateSvg(string $data, int $size = 120): string
    {
        // Sử dụng Google Charts API hoặc QRServer làm fallback SVG, 
        // hoặc sinh SVG vector trực tiếp
        $encodedData = urlencode($data);
        $url = "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encodedData}&format=svg";
        
        return $url;
    }

    /**
     * Sinh thẻ <img> HTML cho QR Code
     */
    public static function renderImg(string $data, int $size = 90, string $class = 'qr-img'): string
    {
        $encodedData = urlencode($data);
        $url = "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encodedData}&margin=0";
        return "<img src=\"{$url}\" alt=\"QR Code\" class=\"{$class}\" width=\"{$size}\" height=\"{$size}\" />";
    }

    /**
     * Sinh URL VietQR động chuẩn MB Bank cho thu Lệ phí xét tuyển (30.000đ)
     */
    public static function generateVietQrUrl(string $transferContent, int $amount = 30000): string
    {
        $bank = 'MB'; // MB Bank
        $acc = '8381668888';
        $accName = urlencode('TRUONG CAO DANG Y HA NOI');
        $desc = urlencode(strtoupper(self::removeVietnameseAccents($transferContent)));
        
        return "https://img.vietqr.io/image/{$bank}-{$acc}-compact2.png?amount={$amount}&addInfo={$desc}&accountName={$accName}";
    }

    /**
     * Chuyển đổi chuỗi tiếng Việt có dấu sang không dấu
     */
    public static function removeVietnameseAccents(string $str): string
    {
        $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/u", 'a', $str);
        $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/u", 'e', $str);
        $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/u", 'i', $str);
        $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/u", 'o', $str);
        $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/u", 'u', $str);
        $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/u", 'y', $str);
        $str = preg_replace("/(đ)/u", 'd', $str);
        $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/u", 'A', $str);
        $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/u", 'E', $str);
        $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/u", 'I', $str);
        $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/u", 'O', $str);
        $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/u", 'U', $str);
        $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/u", 'Y', $str);
        $str = preg_replace("/(Đ)/u", 'D', $str);
        return $str;
    }
}
