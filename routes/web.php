<?php

use Illuminate\Support\Facades\Route;
use App\Models\Trainee;
use App\Http\Controllers\TraineeController;

Route::get('/', function () {
    return view('welcome', [
        'name' => 'Mina',
        'country' => 'Bd',
    ]);
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/role/{rolename}/profile/{id?}', function ($rolename, $id=null) {
    return view('role', [
        'role' => $rolename,
        'id'=> $id,
    ]

    );
});
Route::get('/nav', function () {
    return view('layout.nav');
});
Route::get('/button', function () {
    return view('components.button');
});
// Route::get('/trainees', function () {
//     // $trainees =[
//     //     [
//     //         'id' => 1,
//     //         'name'=> 'Ahasan Habib Roxy',
//     //         'email'=> 'ahasanstu@gmail.com',
//     //         'phone'=> 1783299492,
//     //         'country'=> 'BD'
//     //     ],
//     //     [
//     //         'id' => 2,
//     //         'name' => 'AI Rahat',
//     //         'email'=> 'rahat@gmail.com',
//     //         'phone'=> 1783459492,
//     //         'country'=> 'Italy'
//     //     ],
//     //     [
//     //         'id' => 3,
//     //         'name'=> 'Sohel Rana',
//     //         'email'=> 'rana@gmail.com',
//     //         'phone'=> 1754299492,
//     //         'country'=> 'BD'
//     //     ],
//     //     [
//     //         'id' => 4,
//     //         'name'=> 'Shah Alom',
//     //         'email'=> 'alom@gmail.com',
//     //         'phone'=> 1745299492,
//     //         'country'=> 'BD'
//     //     ]
//     // ];
   

//     return view('pages.trainees.index',[
//         // 'trainees' => $trainees
//         'trainees' => Trainee::all()
//     ]);
// });
Route::get('/trainees',[TraineeController::class, 'index']);

Route::get('/trainees/{id}', function ($id) {
    // $trainees =[
    //     [
    //         'id' => 1,
    //         'name'=> 'Ahasan Habib Roxy',
    //         'email'=> 'ahasanstu@gmail.com',
    //         'phone'=> 1783299492,
    //         'country'=> 'BD'
    //     ],
    //     [
    //         'id' => 2,
    //         'name' => 'AI Rahat',
    //         'email'=> 'rahat@gmail.com',
    //         'phone'=> 1783459492,
    //         'country'=> 'Italy'
    //     ],
    //     [
    //         'id' => 3,
    //         'name'=> 'Sohel Rana',
    //         'email'=> 'rana@gmail.com',
    //         'phone'=> 1754299492,
    //         'country'=> 'BD'
    //     ],
    //     [
    //         'id' => 4,
    //         'name'=> 'Shah Alom',
    //         'email'=> 'alom@gmail.com',
    //         'phone'=> 1745299492,
    //         'country'=> 'BD'
    //     ]
    // ];
    //  $single =array_filter($trainees, fn($item) =>$item['id'] ==$id);
    // dd($single);
    return view('pages.trainees.show',[
        // 'id' => $id,
        // 'trainee'=>$single
        'trainees' => Trainee::find($id)
    ]);
    
    
});