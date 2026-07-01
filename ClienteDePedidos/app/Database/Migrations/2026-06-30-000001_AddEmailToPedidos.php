<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmailToPedidos extends Migration
{
    public function up()
    {
        $fields = [
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ];

        $this->forge->addColumn('pedidos', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('pedidos', ['email']);
    }
}
