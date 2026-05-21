<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table            = 'product_images';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['product_id', 'image', 'sort_order'];

    public function getByProduct($productId)
    {
        return $this->where('product_id', $productId)->orderBy('sort_order', 'ASC')->findAll();
    }

    public function deleteByProduct($productId)
    {
        $images = $this->getByProduct($productId);
        foreach ($images as $img) {
            if (file_exists('uploads/products/' . $img['image'])) {
                unlink('uploads/products/' . $img['image']);
            }
        }
        return $this->where('product_id', $productId)->delete();
    }
}
