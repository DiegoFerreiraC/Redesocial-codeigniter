<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nome' => 'Diego',
                'email' => 'diego@123.com.br',
                'senha' => password_hash('124356', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('usuarios')->insertBatch($data);
    }
}
