<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoriaToProdutos extends Migration
{
    public function up(): void
    {
        $fields = [
            'categoria' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
                'default'    => 'Sem categoria',
            ],
        ];

        $this->forge->addColumn('produtos', $fields);
    }

    public function down(): void
    {
        $this->forge->dropColumn('produtos', ['categoria']);
    }
}
