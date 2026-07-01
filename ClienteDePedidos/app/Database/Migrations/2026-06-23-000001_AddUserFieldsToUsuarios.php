<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserFieldsToUsuarios extends Migration
{
    public function up()
    {
        $fields = [
            'nome' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'default' => null,
            ],
            'ativo' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'null' => false,
                'default' => 1,
            ],
        ];

        $this->forge->addColumn('usuarios', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('usuarios', ['nome', 'ativo']);
    }
}
