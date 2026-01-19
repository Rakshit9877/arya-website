<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\GameRate;
use App\Models\Bet;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MatkaSeeder extends Seeder
{
    public function run(){
        // create demo users
        $user = User::create(['name'=>'Rahul Kumar','email'=>'rahul@example.com','password'=>Hash::make('password')]);
        // games
        $games = [
            ['name'=>'Sridevi','open_time'=>'11:30:00','close_time'=>'12:30:00'],
            ['name'=>'Time Bazar','open_time'=>'12:45:00','close_time'=>'14:55:00'],
            ['name'=>'Milan Day','open_time'=>'13:55:00','close_time'=>'15:55:00'],
            ['name'=>'Rajdhani Day','open_time'=>'14:55:00','close_time'=>'16:55:00'],
            ['name'=>'Kalyan','open_time'=>'16:45:00','close_time'=>'18:45:00']
        ];
        foreach($games as $g){
            $game = Game::create($g);
            GameRate::create(['game_id'=>$game->id,'type'=>'Single','rate'=>'95']);
            GameRate::create(['game_id'=>$game->id,'type'=>'Jodi','rate'=>'950']);
        }
        // sample bets
        Bet::create(['user_id'=>$user->id,'game_id'=>1,'type'=>'Single','number'=>'5','amount'=>100,'status'=>'pending']);
    }
}