<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $grantcode = $request->get('code');
    //return view('index');
    $response = Http::asForm()->withHeaders([
        'Content-Type' => 'application/x-www-form-urlencoded',
        'Authorization' => 'Basic  Yzh0b2VkNjNicGRya21qcmg1Zzh1ZWtnNjoxdDAzdGhlODBuMmt2MWVxaWR1M21xMXBsZXM0M2UzM3VmN3MwOGtyZGtvbjdhMzFocHY1'
    ])->post('https://us-east-1nmxjrh03z.auth.us-east-1.amazoncognito.com/oauth2/token', [
        'grant_type' => 'authorization_code',
        'code' => $grantcode,
        'redirect_uri' => 'https://cognito1.ddns.net/',
    ]);

    $decodedResponse = json_decode($response);
    $accessToken = $decodedResponse->access_token;
    $Userinforesponse = Http::asForm()->withHeaders([
        'Content-Type' => 'application/x-www-form-urlencoded',
        'Authorization' => 'Bearer ' . $accessToken
    ])->get('https://us-east-1nmxjrh03z.auth.us-east-1.amazoncognito.com/oauth2/userInfo');
    $data=json_decode($Userinforesponse, true);

    return view('index', ['data' => $data]);
});
