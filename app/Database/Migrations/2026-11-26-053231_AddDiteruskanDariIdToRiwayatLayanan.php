<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDiteruskanDariIdToRiwayatLayanan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('riwayat_layanan', [
            'diteruskan_dari_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'instansi_id',
            ],
        ]);

        $this->db->query("
            ALTER TABLE riwayat_layanan
            ADD CONSTRAINT fk_riwayat_layanan_diteruskan_dari
            FOREIGN KEY (diteruskan_dari_id)
            REFERENCES instansi(id)
            ON DELETE SET NULL
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE riwayat_layanan
            DROP FOREIGN KEY fk_riwayat_layanan_diteruskan_dari
        ");

        $this->forge->dropColumn(
            'riwayat_layanan',
            'diteruskan_dari_id'
        );
    }
}