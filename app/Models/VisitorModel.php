<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorModel extends Model
{
    protected $table         = 'visitors';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['ip_address', 'user_agent'];
    protected $useTimestamps = false;

    public function getTotal(): int
    {
        $stats = $this->db->table('visitor_stats')->where('id', 1)->get()->getRow();
        return $stats ? (int) $stats->total_count : 0;
    }

    public function incrementTotal(): void
    {
        $this->db->table('visitor_stats')->where('id', 1)->set('total_count', 'total_count + 1', false)->update();
    }

    public function hasVisitedToday(string $ip): bool
    {
        $today = date('Y-m-d');
        return $this->where('ip_address', $ip)
                    ->where('DATE(visited_at)', $today)
                    ->countAllResults() > 0;
    }
}
