<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIconToKeahlian extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('keahlian')) {
            return;
        }

        if (! $this->db->getFieldData('keahlian')) {
            return;
        }

        $fields = array_column($this->db->getFieldData('keahlian'), 'name');
        if (in_array('ikon', $fields, true)) {
            return;
        }

        $this->forge->addColumn('keahlian', [
            'ikon' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
                'after'      => 'nama',
            ],
        ]);
    }

    public function down(): void
    {
        if ($this->db->tableExists('keahlian')) {
            $this->forge->dropColumn('keahlian', 'ikon');
        }
    }
}

