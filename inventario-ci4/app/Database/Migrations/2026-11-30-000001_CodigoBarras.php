<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Código de barras de cada producto (puede repetirse entre modelos distintos). */
class CodigoBarras extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('codigo', 'productos')) {
            $this->forge->addColumn('productos', ['codigo' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true]]);
            $this->db->query('CREATE INDEX productos_codigo ON ' . $this->db->prefixTable('productos') . ' (codigo)');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('codigo', 'productos')) {
            $this->forge->dropColumn('productos', 'codigo');
        }
    }
}
