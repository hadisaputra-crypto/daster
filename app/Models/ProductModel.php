<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model untuk mengelola data Produk Daster
 */
class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields    = ['category_id', 'name', 'price', 'discount', 'stock', 'sold', 'description', 'image', 'created_at'];

    protected $validationRules      = [
        'name'        => 'required|min_length[3]|max_length[255]',
        'price'       => 'required|numeric|greater_than[0]',
        'discount'    => 'permit_empty|numeric|greater_than_equal_to[0]',
        'stock'       => 'permit_empty|integer|greater_than_equal_to[0]',
        'sold'        => 'permit_empty|integer|greater_than_equal_to[0]',
        'description' => 'permit_empty|string',
    ];
    
    /**
     * Mengambil produk beserta nama kategorinya (JOIN)
     */
    public function getProductsWithCategory($id = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('products.*, categories.name as category_name');
        $builder->join('categories', 'categories.id = products.category_id', 'left');
        
        if ($id === null) {
            $builder->orderBy('products.created_at', 'DESC');
            return $builder->get()->getResultArray();
        }
        
        $builder->where('products.id', $id);
        return $builder->get()->getRowArray();
    }

    public function getBestSelling($limit = 4)
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.sold >', 0)
            ->orderBy('products.sold', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getDiscounted($limit = 4)
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.discount >', 0)
            ->orderBy('products.discount', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
