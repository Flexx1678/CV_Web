<?php

namespace App\Models;

use CodeIgniter\Model;

class BiodataModel extends Model
{
    protected $table = 'biodata';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama',
        'role_tag',
        'avatar_initials',
        'intro_title',
        'intro_description',
        'interests',
        'age',
        'email',
        'phone',
        'website',
        'location',
        'resume_heading',
        'resume_subheading',
        'education_heading',
        'education_subheading',
        'education_highlights',
    ];
}

