<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get("/home", function (){
    return "Welcome From Nti";
});
Route::get("/user/edit/{id}", function ($id){
    return "user" . $id;
});


Route::get("/user/delete/{id?}", function ($id = 10){
    return "user" . $id;
});

Route::get("/user/{country}/{age?}", function ($country, $age = 30){
return "User Age Is " . $age . " and Country " . $country;
})->where(["age"=> "[0-9]+", "country"=> "[A-Za-z]+"]);


Route::fallback(function(){
    return "This Page Is No Found";
});

