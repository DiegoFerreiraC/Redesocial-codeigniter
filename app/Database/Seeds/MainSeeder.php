<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        //Chama primeiro o seeder do usuário e depois o do post
        $this->call('UsuarioSeeder');
        $this->call('PostSeeder');
    }
}
