<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionNotice;
use Illuminate\Http\Request;

class PublicVerifyController extends Controller
{
    /**
     * Trang công khai xác thực Giấy báo trúng tuyển khi quét mã QR Code
     */
    public function verify($token)
    {
        $notice = AdmissionNotice::with(['candidate.assignedUser'])
            ->where('verification_token', $token)
            ->first();

        return view('tuyen-sinh.verify', compact('notice', 'token'));
    }
}
