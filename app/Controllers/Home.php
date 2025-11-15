<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\KeahlianModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\PortofolioModel;

class Home extends BaseController
{
    public function index(): string
    {
        $biodata = $this->getBiodata();

        $data = [
            'biodata'            => $biodata,
            'interests'          => $biodata['interests'] ?? [],
            'featuredExperiences'=> $this->getPengalaman(true),
            'skillGroups'        => $this->getKeahlianGrouped(),
            'educations'         => $this->getPendidikan(),
            'portfolioCards'     => $this->getPortofolioCards(),
            'profileDetails'     => $this->buildProfileDetails($biodata),
        ];

        return view('welcome_message', $data);
    }

    public function resume(): string
    {
        $biodata = $this->getBiodata();

        $data = [
            'biodata'           => $biodata,
            'educationTimeline' => $this->getPendidikan(),
            'experiences'       => $this->getPengalaman(),
            'skillGroups'       => $this->getKeahlianGrouped(),
            'portfolioProjects' => $this->getPortofolioByJenis('project'),
        ];

        return view('resume_sections', $data);
    }

    public function education(): string
    {
        $biodata = $this->getBiodata();

        $data = [
            'biodata'           => $biodata,
            'educationTimeline' => $this->getPendidikan(),
            'highlightGroups'   => $biodata['education_highlights'] ?? [],
        ];

        return view('education_detail', $data);
    }

    public function experience(): string
    {
        $biodata = $this->getBiodata();

        $data = [
            'biodata'     => $biodata,
            'experiences' => $this->getPengalaman(),
        ];

        return view('experience_detail', $data);
    }

    public function portfolio(): string
    {
        $biodata = $this->getBiodata();

        $data = [
            'biodata'        => $biodata,
            'projectWorks'   => $this->getPortofolioByJenis('project'),
            'externalLinks'  => $this->getPortofolioByJenis('link'),
        ];

        return view('portfolio_detail', $data);
    }

    /**
     * @return array<string,mixed>
     */
    private function getBiodata(): array
    {
        $record = model(BiodataModel::class)->orderBy('id', 'ASC')->first() ?? [];

        $record['interests'] = $this->decodeJson($record['interests'] ?? '[]');
        $record['education_highlights'] = $this->decodeJson($record['education_highlights'] ?? '[]');

        return $record;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function getKeahlianGrouped(): array
    {
        $rows = model(KeahlianModel::class)
            ->orderBy('kategori', 'ASC')
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        if ($rows === []) {
            return [];
        }

        $grouped = [];
        foreach ($rows as $row) {
            $kategori = $row['kategori'] ?? 'Lainnya';
            if (! isset($grouped[$kategori])) {
                $grouped[$kategori] = [
                    'name'   => $kategori,
                    'skills' => [],
                ];
            }
            $grouped[$kategori]['skills'][] = $row;
        }

        return array_values($grouped);
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function getPendidikan(): array
    {
        $rows = model(PendidikanModel::class)
            ->orderBy('urutan', 'ASC')
            ->findAll();

        foreach ($rows as &$row) {
            $row['period'] = $this->formatPeriod(
                $row['tahun_mulai'] ?? null,
                $row['tahun_selesai'] ?? null,
                false
            );
        }

        return $rows;
    }

    /**
     * @param bool $featuredOnly
     *
     * @return array<int,array<string,mixed>>
     */
    private function getPengalaman(bool $featuredOnly = false): array
    {
        $model = model(PengalamanModel::class)
            ->orderBy('urutan', 'ASC');

        if ($featuredOnly) {
            $model->where('utama', true);
        }

        $rows = $model->findAll();

        foreach ($rows as &$row) {
            $row['period'] = $this->formatPeriod(
                $row['tahun_mulai'] ?? null,
                $row['tahun_selesai'] ?? null,
                (bool) ($row['sedang'] ?? false)
            );
            $row['highlights'] = $this->decodeJson($row['highlight'] ?? '[]');
        }

        return $rows;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function getPortofolioByJenis(string $jenis): array
    {
        return model(PortofolioModel::class)
            ->where('jenis', $jenis)
            ->orderBy('urutan', 'ASC')
            ->findAll();
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function getPortofolioCards(): array
    {
        $links = $this->getPortofolioByJenis('link');
        $projects = $this->getPortofolioByJenis('project');

        $combined = array_merge($links, $projects);
        usort(
            $combined,
            static fn (array $a, array $b): int => ($a['urutan'] ?? 0) <=> ($b['urutan'] ?? 0)
        );

        return $combined;
    }

    /**
     * @return array<int,array<string,string>>
     */
    private function buildProfileDetails(array $biodata): array
    {
        $details = [];

        if (! empty($biodata['age'])) {
            $details[] = [
                'icon'      => '🎂',
                'value'     => $biodata['age'],
                'sub_label' => 'Usia',
            ];
        }

        if (! empty($biodata['website'])) {
            $details[] = [
                'icon'      => '🧭',
                'value'     => $biodata['website'],
                'sub_label' => 'Website',
                'url'       => $this->ensureScheme($biodata['website']),
            ];
        }

        if (! empty($biodata['email'])) {
            $details[] = [
                'icon'      => '✉️',
                'value'     => $biodata['email'],
                'sub_label' => 'Email',
                'url'       => 'mailto:' . $biodata['email'],
            ];
        }

        if (! empty($biodata['phone'])) {
            $details[] = [
                'icon'      => '📱',
                'value'     => $biodata['phone'],
                'sub_label' => 'Telepon',
                'url'       => 'tel:' . preg_replace('/\s+/', '', $biodata['phone']),
            ];
        }

        if (! empty($biodata['location'])) {
            $details[] = [
                'icon'      => '📍',
                'value'     => $biodata['location'],
                'sub_label' => 'Domisili',
            ];
        }

        return $details;
    }

    /**
     * @return array<int|string,mixed>
     */
    private function decodeJson(?string $value)
    {
        if ($value === null || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function ensureScheme(string $url): string
    {
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }

        return 'https://' . ltrim($url, '/');
    }

    private function formatPeriod(?int $startYear, ?int $endYear, bool $isCurrent): string
    {
        $start = $startYear ? (string) $startYear : '';
        $end = '';

        if ($isCurrent) {
            $end = 'Sekarang';
        } elseif ($endYear) {
            $end = (string) $endYear;
        }

        if ($start && $end) {
            return $start . ' – ' . $end;
        }

        return $start ?: $end;
    }
}
