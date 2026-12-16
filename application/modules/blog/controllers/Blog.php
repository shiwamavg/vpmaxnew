<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Blog extends MX_Controller {

    private function loadBlogs() {
        $this->load->database();
        $this->load->helper('pm_blog');
        return pm_blog_posts($this->db);
    }

    function index() {
        redirect('blog', 'location', 301);
    }

    function view(){
        $this->load->library('pagination');
        $this->load->helper('text'); 

        $all_blogs = array_reverse($this->loadBlogs());
        $total_rows = count($all_blogs);
        $per_page = 6;
        $offset = (int) $this->uri->segment(3);

        $path = $this->uri->uri_string();
        if ($path !== 'blog' && !preg_match('#^blog/view(?:/[0-9]+)?$#D', $path)) {
            echo Modules::run('home/error');
            return;
        }
        if ($offset % $per_page || ($offset && $offset >= $total_rows)) {
            echo Modules::run('home/error');
            return;
        }
        $preferred = $offset ? 'blog/view/' . $offset : 'blog';
        if ($path !== $preferred) {
            redirect($preferred, 'location', 301);
            return;
        }
        $config['first_url'] = site_url('blog');
        $config['base_url'] = site_url('blog/view');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $per_page;
        $config['uri_segment'] = 3;

        $config['full_tag_open'] = '<ul class="styled-pagination clearfix text-center">';
        $config['full_tag_close'] = '</ul>';
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li><a href="#" class="active rc_first_hr color_dark">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';
        $config['last_link'] = 'Last';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';
        $config['first_link'] = 'First';

        $this->pagination->initialize($config);

        $data['blogs'] = array_slice($all_blogs, $offset, $per_page);
        $data['total'] = $total_rows;
        $data['page'] = 1 + intdiv($offset, $per_page);
        $suffix = $offset ? ' | Page ' . $data['page'] : '';
        $data['title'] = "Moving Checklist and Packing Guides | VP Max" . $suffix;
        $data['description'] = "Prepare for moving day with a practical checklist for comparing estimates, choosing packing materials and checking delivery." . $suffix;
        $data['module'] = "blog";
        $data['view_file'] = "blog"; 

        echo Modules::run('template/layout2', $data);
    }

    function read($slug = '') {
        $posts = $this->loadBlogs();
        $key = pm_blog_slug($slug);
        $post = null;
        // Exact public slugs take priority over old title and numeric links.
        foreach ($posts as $row) {
            if ($row['slug'] === $key) {
                $post = $row;
                break;
            }
            $legacy = preg_replace('/[^a-z0-9\s-]/', '', strtolower($row['title']));
            if (!$post && $key !== '' && ($key === (string) $row['id'] || pm_blog_slug($legacy) === $key
                || pm_blog_slug($row['title']) === $key)) {
                $post = $row;
            }
        }
        if (!$post) {
            echo Modules::run('home/error');
            return;
        }
        $preferred = 'blog/' . $post['slug'];
        if ($this->uri->uri_string() !== $preferred) {
            redirect($preferred, 'location', 301);
            return;
        }
        $others = array_filter($posts, function ($row) use ($post) {
            return $row['id'] !== $post['id'];
        });
        $data = [
            'article' => $post,
            'article_url' => 'https://vpmaxpackersandmovers.com/' . $preferred,
            'recent_posts' => array_slice(array_reverse($others), 0, 5),
            'title' => trim($post['meta_title'] ?? '') ?: $post['title'] . ' | VP Max',
            'description' => pm_blog_text($post['meta_desc'] ?? '') ?: $post['excerpt'],
            'img' => $post['image_url'],
            'module' => 'blog',
            'view_file' => 'view',
        ];
        echo Modules::run('template/layout2', $data);
    }
}
