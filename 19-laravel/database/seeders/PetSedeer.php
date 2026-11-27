<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Pet;

class PetSedeer extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pet = new pet();
        $pet->name         = 'chiqui';
        $pet->kind         = 'Dog';
        $pet->weight       = 5.4;
        $pet->age          = 6;
        $pet->breed        = 'pincher';
        $pet->location     = 'Manizales';
        $pet->description  = 'Es una enana sancona fea, pero adorable';
        $pet->save();

        $pet = new pet();
        $pet->name         = 'michi';
        $pet->kind         = 'Cat';
        $pet->weight       = 3.2;
        $pet->age          = 3;
        $pet->breed        = 'siames';
        $pet->location     = 'Bogotá DC';
        $pet->description  = 'Es un gato muy lindo, pero muy travieso';
        $pet->save();

        $pet = new pet();
        $pet->name         = 'charly';
        $pet->kind         = 'horse';
        $pet->weight       = 500.0;
        $pet->age          = 5;
        $pet->breed        = 'thoroughbred';
        $pet->location     = 'Medellín';
        $pet->description  = 'Es un caballo muy fuerte, pero muy gentil';
        $pet->save();
    }
}
