<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PedidoEmailTest extends CIUnitTestCase
{
    public function testPedidoAceitaCampoEmail(): void
    {
        $model = new \App\Models\PedidoModel();
        $data = [
            'status' => 'novo',
            'nome' => 'Cliente Teste',
            'telefone' => '99999-9999',
            'email' => 'cliente@teste.com',
        ];

        $id = $model->insert($data);

        $this->assertIsNumeric($id);
        $pedido = $model->find($id);
        $this->assertSame('cliente@teste.com', $pedido['email']);

        $model->delete($id, true);
    }
}
