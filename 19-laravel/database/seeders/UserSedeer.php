<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserSedeer extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ORM => Eloquent (Recomendead)
        $user = new User();
        $user->document     = 75123120;
        $user->fullname     = 'John Wick';
        $user->gender       = 'Male';
        $user->birthdate    = '1948-10-11';
        $user->phone        = '3101231200';
        $user->email        = 'johnw@mail.com';
        $user->password     = bcrypt('admin');
        $user->role         = 'Administrador';
        $user->save();

        //Array
        DB::table('users')->insert([
            'document'      => 75123121,
            'fullname'      => 'Lara Croft',
            'gender'        => 'Female',
            'birthdate'     => '1988-08-05',
            'phone'         => '3101231211',
            'email'         => 'lara@mail.com',
            'password'      => bcrypt('12345'),
            'created_at'    => now(),
            'updated_at'    => now()
        ]);
    }   
}
