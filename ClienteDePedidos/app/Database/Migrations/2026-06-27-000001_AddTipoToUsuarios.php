<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTipoToUsuarios extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        if (! $db->fieldExists('tipo', 'usuarios')) {
            $fields = [
                'tipo' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => false,
                    'default' => 'usuario',
                ],
            ];

            $this->forge->addColumn('usuarios', $fields);
        }

        $db->table('usuarios')
            ->set(['tipo' => 'super_admin'])
            ->where('email', 'glauco.2022005150@aluno.iffar.edu.br')
            ->update();
    }

    public function down()
    {
        $db = \Config\Database::connect();

        if ($db->fieldExists('tipo', 'usuarios')) {
            $this->forge->dropColumn('usuarios', ['tipo']);
        }
    }
}
