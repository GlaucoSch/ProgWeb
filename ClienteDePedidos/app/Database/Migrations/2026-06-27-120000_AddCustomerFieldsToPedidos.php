<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCustomerFieldsToPedidos extends Migration
{
    public function up()
    {
        $fields = [
            'nome' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'telefone' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
            ],
            'observacoes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('pedidos', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('pedidos', ['nome', 'telefone', 'observacoes']);
    }
}
