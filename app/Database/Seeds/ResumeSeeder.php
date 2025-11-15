<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use DateTime;

class ResumeSeeder extends Seeder
{
    public function run(): void
    {
        $now = (new DateTime())->format('Y-m-d H:i:s');

        $tables = ['portofolio', 'pengalaman', 'pendidikan', 'keahlian', 'biodata'];
        $this->db->disableForeignKeyChecks();
        foreach ($tables as $table) {
            if ($this->db->tableExists($table)) {
                $this->db->table($table)->truncate();
            }
        }
        $this->db->enableForeignKeyChecks();

        $interests = json_encode([
            ['icon' => '🎮', 'name' => 'Gaming'],
            ['icon' => '🎬', 'name' => 'Film Making'],
            ['icon' => '✈️', 'name' => 'Traveling'],
        ], JSON_UNESCAPED_UNICODE);

        $educationHighlights = json_encode([
            [
                'title' => 'Keterampilan yang Diperoleh',
                'items' => [
                    'Analisis konsep seni rupa dan penerapannya ke identitas merek modern.',
                    'Pembuatan sistem visual terukur melalui studi tipografi dan teori warna.',
                    'Pemahaman alur produksi motion graphics dari storyboard hingga final render.',
                    'Pendekatan riset human-centered untuk menggali cerita brand.',
                ],
            ],
            [
                'title' => 'Proyek Akademik Unggulan',
                'items' => [
                    'Rebranding festival seni kampus dengan aset cetak dan digital terpadu.',
                    'Motion ident untuk startup sosial bertema pendidikan.',
                    'Penelitian desain buku fotografi bertema urban culture.',
                ],
            ],
        ], JSON_UNESCAPED_UNICODE);

        $this->db->table('biodata')->insert([
            'nama' => 'Sunil Kumar',
            'role_tag' => 'Logo · Brand Designer',
            'avatar_initials' => 'SK',
            'intro_title' => 'My name is Sunil Kumar.',
            'intro_description' => 'I am a self-taught logo and brand designer with 4+ years crafting modern, clean, and minimal identities that leave a lasting impression. I love translating stories into timeless visuals and designing thoughtful brand systems end to end.',
            'interests' => $interests,
            'age' => '26 Tahun',
            'email' => 'hello@iamsunilfreelancer.com',
            'phone' => '+91 98990 52055',
            'website' => 'iamsunilfreelancer.com',
            'location' => 'India',
            'resume_heading' => 'Ringkasan Profesional Sunil Kumar',
            'resume_subheading' => 'Halaman ini memuat kilas balik pendidikan, pengalaman organisasi, proyek, hingga keahlian utama yang membentuk kemampuan Sunil dalam merancang identitas merek dan kampanye visual.',
            'education_heading' => 'Evolusi Pendidikan Sunil Kumar',
            'education_subheading' => 'Perjalanan akademik Sunil memadukan landasan seni rupa, desain grafis, dan humaniora. Halaman ini merangkum proses belajar yang membentuk perspektif kreatif dan pendekatan strategisnya terhadap branding.',
            'education_highlights' => $educationHighlights,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->db->table('keahlian')->insertBatch([
            ['kategori' => 'Design Tools', 'nama' => 'Adobe Illustrator', 'ikon' => 'https://upload.wikimedia.org/wikipedia/commons/f/fb/Adobe_Illustrator_CC_icon.svg', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Design Tools', 'nama' => 'Adobe Photoshop', 'ikon' => 'https://upload.wikimedia.org/wikipedia/commons/a/af/Adobe_Photoshop_CC_icon.svg', 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Design Tools', 'nama' => 'Adobe InDesign', 'ikon' => 'https://upload.wikimedia.org/wikipedia/commons/4/48/Adobe_InDesign_CC_icon.svg', 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Design Tools', 'nama' => 'Adobe XD', 'ikon' => 'https://upload.wikimedia.org/wikipedia/commons/d/dc/Adobe_XD_CC_icon.svg', 'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Editing Tools', 'nama' => 'Adobe After Effects', 'ikon' => 'https://upload.wikimedia.org/wikipedia/commons/c/cb/Adobe_After_Effects_CC_icon.svg', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Editing Tools', 'nama' => 'Adobe Premiere Pro', 'ikon' => 'https://upload.wikimedia.org/wikipedia/commons/c/c2/Adobe_Premiere_Pro_CC_icon.svg', 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Editing Tools', 'nama' => 'DaVinci Resolve', 'ikon' => 'https://upload.wikimedia.org/wikipedia/commons/4/46/DaVinci_Resolve_17_Logo.svg', 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Languages', 'nama' => 'Hindi', 'ikon' => '🇮🇳', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Languages', 'nama' => 'English (UK)', 'ikon' => '🇬🇧', 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['kategori' => 'Languages', 'nama' => 'English (US)', 'ikon' => '🇺🇸', 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('pendidikan')->insertBatch([
            [
                'jenjang' => 'Graduation',
                'jurusan' => 'Bachelor of Fine Arts',
                'institusi' => 'IGNOU Delhi, India',
                'lokasi' => 'Delhi, India',
                'tahun_mulai' => 2017,
                'tahun_selesai' => 2021,
                'deskripsi' => 'Memperdalam seni rupa, teori warna, dan desain komunikasi visual sebagai fondasi pengembangan identitas merek.',
                'urutan' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenjang' => 'Diploma',
                'jurusan' => 'Animation & Graphic Design',
                'institusi' => 'Delhi, India',
                'lokasi' => 'Delhi, India',
                'tahun_mulai' => 2017,
                'tahun_selesai' => 2018,
                'deskripsi' => 'Fokus pada animasi dasar, motion graphics, serta penggunaan tools Adobe untuk kebutuhan kreatif profesional.',
                'urutan' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenjang' => 'High School',
                'jurusan' => 'Humanities',
                'institusi' => 'Delhi Cantonment, India',
                'lokasi' => 'Delhi, India',
                'tahun_mulai' => 2017,
                'tahun_selesai' => 2017,
                'deskripsi' => 'Mendalami studi humaniora yang menumbuhkan sensitivitas terhadap budaya dan narasi, penting bagi desain branding.',
                'urutan' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $this->db->table('pengalaman')->insertBatch([
            [
                'judul' => 'Freelancer',
                'peran' => 'Logo · Brand Designer',
                'perusahaan' => 'Freelance',
                'lokasi' => 'Remote',
                'tahun_mulai' => 2021,
                'tahun_selesai' => null,
                'sedang' => true,
                'utama' => true,
                'highlight' => json_encode([
                    'Mengerjakan beragam proyek identitas merek lintas industri.',
                    'Berkoordinasi dengan klien internasional untuk solusi desain end-to-end.',
                    'Mengembangkan skill set visual yang fleksibel dan adaptif.',
                    'Menyesuaikan diri dengan tantangan unik dan kebutuhan khusus klien.',
                ], JSON_UNESCAPED_UNICODE),
                'deskripsi' => 'Mengembangkan identitas visual end-to-end untuk klien internasional serta membangun sistem brand yang konsisten.',
                'urutan' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Meetzed',
                'peran' => 'Graphic Designer',
                'perusahaan' => 'Meetzed',
                'lokasi' => 'New Delhi, India',
                'tahun_mulai' => 2020,
                'tahun_selesai' => 2021,
                'sedang' => false,
                'utama' => true,
                'highlight' => json_encode([
                    'Berkolaborasi mendukung Lead Designer pada berbagai kampanye branding.',
                    'Menciptakan identitas visual unik untuk peluncuran produk baru.',
                    'Memanfaatkan Adobe Illustrator, Photoshop, dan InDesign secara intensif.',
                ], JSON_UNESCAPED_UNICODE),
                'deskripsi' => 'Mendukung lead designer dalam merancang identitas kampanye dan aset pemasaran lintas kanal.',
                'urutan' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'CreativEase Collective',
                'peran' => 'Branding Lead',
                'perusahaan' => 'CreativEase Collective',
                'lokasi' => 'Delhi, India',
                'tahun_mulai' => 2019,
                'tahun_selesai' => 2020,
                'sedang' => false,
                'utama' => false,
                'highlight' => json_encode([
                    'Menginisiasi proyek kolaboratif untuk UMKM lokal.',
                    'Menyusun strategi brand berbasis riset pengguna.',
                ], JSON_UNESCAPED_UNICODE),
                'deskripsi' => 'Menginisiasi proyek kolaboratif untuk UMKM lokal dan menyusun strategi brand berbasis riset pengguna.',
                'urutan' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Spark Studios',
                'peran' => 'Design Intern',
                'perusahaan' => 'Spark Studios',
                'lokasi' => 'Delhi, India',
                'tahun_mulai' => 2018,
                'tahun_selesai' => 2019,
                'sedang' => false,
                'utama' => false,
                'highlight' => json_encode([
                    'Mendukung tim kreatif menyiapkan storyboard animasi.',
                    'Mempersiapkan aset visual untuk kampanye teknologi edukasi.',
                ], JSON_UNESCAPED_UNICODE),
                'deskripsi' => 'Mendukung tim kreatif menyiapkan storyboard, aset animasi, dan visual pendukung kampanye teknologi edukasi.',
                'urutan' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $this->db->table('portofolio')->insertBatch([
            [
                'jenis' => 'link',
                'judul' => 'Bento',
                'ringkasan' => null,
                'ikon' => '🧭',
                'url' => '#',
                'urutan' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenis' => 'link',
                'judul' => 'Behance',
                'ringkasan' => null,
                'ikon' => '🅱️',
                'url' => '#',
                'urutan' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenis' => 'link',
                'judul' => 'Instagram',
                'ringkasan' => null,
                'ikon' => '📸',
                'url' => '#',
                'urutan' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenis' => 'link',
                'judul' => 'Youtube',
                'ringkasan' => null,
                'ikon' => '▶️',
                'url' => '#',
                'urutan' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenis' => 'link',
                'judul' => 'Dribbble',
                'ringkasan' => null,
                'ikon' => '🏀',
                'url' => '#',
                'urutan' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenis' => 'project',
                'judul' => 'Brand Identity – Bento Studio',
                'ringkasan' => 'Membangun sistem identitas modular untuk studio kreatif, mencakup logo fleksibel, palet warna neon, dan toolkit media sosial.',
                'ikon' => null,
                'url' => '#',
                'urutan' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenis' => 'project',
                'judul' => 'Campaign Rebranding – Meetzed',
                'ringkasan' => 'Menyusun ulang visual campaign lintas saluran, menghadirkan gaya ilustrasi baru dan guideline konten video pendek.',
                'ikon' => null,
                'url' => '#',
                'urutan' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'jenis' => 'project',
                'judul' => 'Logo Suite – Local Market Collective',
                'ringkasan' => 'Mendesain rangkaian logo adaptif untuk komunitas UMKM, lengkap dengan ikonografi dan elemen kemasan.',
                'ikon' => null,
                'url' => '#',
                'urutan' => 8,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

