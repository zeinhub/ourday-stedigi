<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // get json from public/data.json
    $data = json_decode(file_get_contents(public_path('data.json')), true);

    return view('welcome', [
        'groom' => $data['groom'],
        'bride' => $data['bride'],
        'wedding_ceremony' => $data['wedding_ceremony'],
        'wedding_reception' => $data['wedding_reception'],
        'media' => $data['media'],
        'gift_details' => $data['gift_details'],
    ]);
});

Route::get('/bambang', function () {
    $dataJson = DB::table('invitations')->first();
    $data = json_decode($dataJson->data, true);

    return view('theme.basic.index', [
        'data' => $data,
        'slug' => $dataJson->slug,
        'mediaBase' => 'storage/invitations/' . $dataJson->slug . '/media/',
    ]);
});
