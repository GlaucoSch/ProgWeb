<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table         = 'produtos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nome', 'preco', 'foto', 'imagem_base64', 'categoria', 'estoque'];

    protected function beforeInsert(array $data): array
    {
        return $this->sanitizeDataForDatabase($data);
    }

    protected function beforeUpdate(array $data): array
    {
        return $this->sanitizeDataForDatabase($data);
    }

    private function sanitizeDataForDatabase(array $data): array
    {
        if (! $this->db->tableExists($this->table)) {
            return $data;
        }

        $fields = $this->db->getFieldNames($this->table);

        if (! in_array('imagem_base64', $fields, true)) {
            unset($data['imagem_base64']);
        }

        return $data;
    }

    protected $useTimestamps = true;

    protected $validationRules = [
        'nome'      => 'required|min_length[2]|max_length[100]',
        'preco'     => 'required|decimal|greater_than[0]',
        'categoria' => 'required|min_length[2]|max_length[100]',
    ];

    // protected $validationMessages = [
    //     'nome' => [
    //         'required'   => 'O nome do produto e obrigatorio.',
    //         'min_length' => 'O nome deve ter pelo menos 2 caracteres.',
    //         'max_length' => 'O nome deve ter no maximo 100 caracteres.',
    //     ],
    //     'preco' => [
    //         'required'      => 'O preco e obrigatorio.',
    //         'decimal'       => 'Informe um preco valido (ex: 12.50).',
    //         'greater_than'  => 'O preco deve ser maior que zero.',
    //     ],
    // ];
}
