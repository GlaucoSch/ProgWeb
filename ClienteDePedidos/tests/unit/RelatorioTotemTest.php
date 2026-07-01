<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class RelatorioTotemTest extends CIUnitTestCase
{
    public function testRelatorioTotemExisteNoController(): void
    {
        $controller = new \App\Controllers\ClienteController();

        $this->assertTrue(method_exists($controller, 'relatorioTotem'));
    }
}
