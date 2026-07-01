<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImagemBase64ToProdutos extends Migration
{
    public function up(): void
    {
        $fields = [
            'imagem_base64' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('produtos', $fields);
    }

    public function down(): void
    {
        $this->forge->dropColumn('produtos', ['imagem_base64']);
    }
}
