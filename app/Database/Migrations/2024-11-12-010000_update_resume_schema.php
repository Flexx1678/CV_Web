<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateResumeSchema extends Migration
{
    public function up(): void
    {
        $tables = [
            'education_highlights',
            'education_highlight_groups',
            'portfolios',
            'skills',
            'skill_groups',
            'experience_highlights',
            'experiences',
            'educations',
            'interests',
            'profile_details',
            'profiles',
            'portofolio',
            'pengalaman',
            'pendidikan',
            'keahlian',
            'biodata',
        ];
        foreach ($tables as $table) {
            if ($this->db->tableExists($table)) {
                $this->forge->dropTable($table, true);
            }
        }

        // Biodata
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'role_tag' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'avatar_initials' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
            'intro_title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'intro_description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'interests' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON array of interests',
            ],
            'age' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'website' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'resume_heading' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'resume_subheading' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'education_heading' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'education_subheading' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'education_highlights' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON array of highlight groups',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('biodata');

        // Keahlian
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'kategori' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
            ],
            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
            ],
            'sort_order' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('keahlian');

        // Pendidikan
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'jenjang' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
            ],
            'jurusan' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'institusi' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'lokasi' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'tahun_mulai' => [
                'type' => 'INT',
                'null' => true,
            ],
            'tahun_selesai' => [
                'type' => 'INT',
                'null' => true,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'urutan' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pendidikan');

        // Pengalaman
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'judul' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'peran' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'perusahaan' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'lokasi' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'tahun_mulai' => [
                'type' => 'INT',
                'null' => true,
            ],
            'tahun_selesai' => [
                'type' => 'INT',
                'null' => true,
            ],
            'sedang' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'utama' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'highlight' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'urutan' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pengalaman');

        // Portofolio
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'jenis' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'link',
            ],
            'judul' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'ringkasan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'ikon' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
            'url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'urutan' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('portofolio');
    }

    public function down(): void
    {
        $this->forge->dropTable('portofolio', true);
        $this->forge->dropTable('pengalaman', true);
        $this->forge->dropTable('pendidikan', true);
        $this->forge->dropTable('keahlian', true);
        $this->forge->dropTable('biodata', true);
    }
}

