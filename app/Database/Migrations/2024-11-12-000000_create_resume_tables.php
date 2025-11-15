<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateResumeTables extends Migration
{
    public function up(): void
    {
        // Profiles
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'full_name' => [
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
                'constraint' => 8,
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
        $this->forge->createTable('profiles');

        // Profile details
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'label' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'value' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'sub_label' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'icon' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
            'url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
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
        $this->forge->createTable('profile_details');

        // Interests
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'icon' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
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
        $this->forge->createTable('interests');

        // Educations
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'discipline' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'institution' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'start_year' => [
                'type' => 'INT',
                'null' => true,
            ],
            'end_year' => [
                'type' => 'INT',
                'null' => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->createTable('educations');

        // Experiences
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'role' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'organization' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => true,
            ],
            'type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'start_year' => [
                'type' => 'INT',
                'null' => true,
            ],
            'end_year' => [
                'type' => 'INT',
                'null' => true,
            ],
            'is_current' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'is_featured' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'summary' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->createTable('experiences');

        // Experience highlights
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'experience_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'highlight' => [
                'type' => 'TEXT',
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
        $this->forge->addForeignKey('experience_id', 'experiences', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('experience_highlights');

        // Skill groups
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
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
        $this->forge->createTable('skill_groups');

        // Skills
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'skill_group_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'name' => [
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
        $this->forge->addForeignKey('skill_group_id', 'skill_groups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('skills');

        // Portfolios
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'link',
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'summary' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'icon' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
            'url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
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
        $this->forge->createTable('portfolios');

        // Education highlight groups
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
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
        $this->forge->createTable('education_highlight_groups');

        // Education highlights
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'group_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'content' => [
                'type' => 'TEXT',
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
        $this->forge->addForeignKey('group_id', 'education_highlight_groups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('education_highlights');
    }

    public function down(): void
    {
        $this->forge->dropTable('education_highlights', true);
        $this->forge->dropTable('education_highlight_groups', true);
        $this->forge->dropTable('portfolios', true);
        $this->forge->dropTable('skills', true);
        $this->forge->dropTable('skill_groups', true);
        $this->forge->dropTable('experience_highlights', true);
        $this->forge->dropTable('experiences', true);
        $this->forge->dropTable('educations', true);
        $this->forge->dropTable('interests', true);
        $this->forge->dropTable('profile_details', true);
        $this->forge->dropTable('profiles', true);
    }
}

