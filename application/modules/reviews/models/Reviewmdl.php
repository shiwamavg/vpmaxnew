<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reviewmdl extends CI_Model
{
    private function saveToJson($filename, $data) {
        $path = FCPATH . 'admin_data/' . $filename;
        $current_data = [];
        if (file_exists($path)) {
            $current_data = json_decode(file_get_contents($path), true) ?: [];
        }
        $data['id'] = time();
        $data['status'] = 'show';
        $data['created_at'] = date('Y-m-d H:i:s');
        $current_data[] = $data;
        file_put_contents($path, json_encode($current_data, JSON_PRETTY_PRINT));
    }

    //ADD REVIEWS
    public function insert_reviews($data)
    {
        $this->saveToJson('reviews.json', $data);
        return true;
        // return $this->db->insert('reviews', $data);
    }
    
    public function published_summary()
    {
        $distribution = array_fill_keys([5, 4, 3, 2, 1], 0);
        if ($this->db->table_exists('reviews')) {
            $rows = $this->db->select('stars, COUNT(*) AS votes', false)
                ->where('status', 1)->where_in('stars', array_keys($distribution))
                ->group_by('stars')->get('reviews')->result_array();
            foreach ($rows as $row) {
                $distribution[(int) $row['stars']] = (int) $row['votes'];
            }
        }
        $count = array_sum($distribution);
        $sum = 0;
        foreach ($distribution as $stars => $votes) {
            $sum += $stars * $votes;
        }
        return ['count' => $count, 'average' => $count ? round($sum / $count, 1) : null, 'distribution' => $distribution];
    }

    public function recent_published($limit, $city = '')
    {
        if (!$this->db->table_exists('reviews')) {
            return [];
        }
        $sql = 'SELECT r_id, r_title, r_desc, name, stars, posted_date FROM reviews
                WHERE status = 1 AND stars BETWEEN 1 AND 5';
        $bindings = [];
        if ($city !== '') {
            // Match a city or a neighbourhood followed by a comma and the city.
            $sql .= " AND (LOWER(TRIM(r_title)) = ? OR LOWER(TRIM(r_title)) LIKE ?)";
            $bindings = [strtolower($city), '%, ' . strtolower($city)];
        }
        $sql .= ' ORDER BY posted_date DESC, r_id DESC LIMIT ' . (int) $limit;
        return $this->db->query($sql, $bindings)->result_array();
    }
}
