<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductCommentModel extends Model
{
    protected $table            = 'product_comments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['product_id', 'name', 'content'];

    protected $validationRules = [
        'name'    => 'required|min_length[2]|max_length[100]',
        'content' => 'required|min_length[5]',
    ];

    public function getByProduct($productId)
    {
        return $this->where('product_id', $productId)->orderBy('created_at', 'DESC')->findAll();
    }
}
