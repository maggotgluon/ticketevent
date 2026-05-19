<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    public function show($token)
    {
        return response(QrCode::format('png')->size(300)->generate($token))
            ->header('Content-Type', 'image/png');
    }
}
