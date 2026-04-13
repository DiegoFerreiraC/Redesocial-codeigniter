<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLikes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'postagem_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'usuario_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey(
            'postagem_id',
            'postagens',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'usuario_id',
            'usuarios',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Evita duplicar likes
        $this->forge->addUniqueKey(['postagem_id', 'usuario_id']);

        $this->forge->createTable('likes', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('likes');
    }
}