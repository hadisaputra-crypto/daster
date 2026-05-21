<?php

namespace App\Models;

use CodeIgniter\Model;

class SliderModel extends Model
{
    protected $table            = 'sliders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['product_id', 'image', 'caption', 'subtitle', 'sort_order', 'status'];

    protected $validationRules = [
        'caption'    => 'required|min_length[3]|max_length[255]',
        'sort_order' => 'permit_empty|integer',
        'status'     => 'required|in_list[0,1]',
    ];

    public function getSlidersWithProduct($id = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('sliders.*, products.name as product_name, products.price, products.image as product_image');
        $builder->join('products', 'products.id = sliders.product_id', 'left');
        $builder->where('sliders.status', 1);
        $builder->orderBy('sliders.sort_order', 'ASC');
        if ($id !== null) {
            $builder->where('sliders.id', $id);
            return $builder->get()->getRowArray();
        }
        return $builder->get()->getResultArray();
    }

    public function getActiveSliders()
    {
        return $this->where('status', 1)->orderBy('sort_order', 'ASC')->findAll();
    }
}
