<?php
namespace App\Models;
class Trainee{ 
    public static $trainess =[
        
        [
            'id' => 1,
            'name'=> 'Ahasan Habib Roxy',
            'email'=> 'ahasanstu@gmail.com',
            'phone'=> 1783299492,
            'country'=> 'BD'
        ],
        [
            'id' => 2,
            'name' => 'AI Rahat',
            'email'=> 'rahat@gmail.com',
            'phone'=> 1783459492,
            'country'=> 'Italy'
        ],
        [
            'id' => 3,
            'name'=> 'Sohel Rana',
            'email'=> 'rana@gmail.com',
            'phone'=> 1754299492,
            'country'=> 'BD'
        ],
        [
            'id' => 4,
            'name'=> 'Shah Alom',
            'email'=> 'alom@gmail.com',
            'phone'=> 1745299492,
            'country'=> 'BD'
        ]
    ];

    public static function all(){
        return self::$trainess;
    }
    public static function find($id){
        return collect(self::$trainess)->firstWhere('id',$id);
    }
    
}
?>