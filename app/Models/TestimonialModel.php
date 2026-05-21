<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table            = 'testimonials';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'role', 'content', 'rating', 'image', 'status'];

    protected $validationRules = [
        'name'    => 'required|min_length[3]|max_length[100]',
        'content' => 'required|min_length[10]',
        'rating'  => 'required|in_list[1,2,3,4,5]',
        'role'    => 'permit_empty|max_length[100]',
        'status'  => 'required|in_list[0,1]',
    ];

    public function getActiveTestimonials()
    {
        return $this->where('status', 1)->orderBy('created_at', 'DESC')->findAll();
    }
}
