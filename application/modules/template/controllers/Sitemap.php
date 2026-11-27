<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*
| Writes sitemap.xml (open /generate-sitemap after deploying).
|
| Only indexable pages go in: main pages, blog posts and branch-city pages.
| Templated pages (non-branch cities, localities, city+service and from-to
| pages) are noindexed and left out; see SEO_INDEX_TEMPLATE_PAGES in
| application/helpers/seo_helper.php.
*/
class Sitemap extends MX_Controller {

    private $base_url = 'https://vpmaxpackersandmovers.com';

    public function index() {
        $this->write_file();
    }

    private function locality_parent_slugs() {
        return [
            'bhopal', 'chandigarh', 'dewas', 'ghaziabad', 'gurugram', 'indore',
            'jabalpur', 'mumbai', 'nagpur', 'pune', 'raipur', 'sagar', 'ujjain', 'wardha'
        ];
    }

    /** Public URL of a branch-city page (same rules as Packers_movers::city()). */
    private function branch_url($branch) {
        $city = seo_slug($branch['city']);
        $state = seo_slug($branch['state']);
        if (in_array($state, $this->locality_parent_slugs(), true)) {
            return $this->base_url . '/' . $state . '/' . $city;
        }
        return $this->base_url . '/' . $city . '-packers-movers-' . $state;
    }

    private function static_pages() {
        return [
            ['', 'Home'],
            ['about-us', 'About Us'],
            ['household-shifting', 'Household Shifting'],
            ['office-shifting', 'Office Shifting'],
            ['local-shifting', 'Local Shifting'],
            ['domestic-shifting', 'Domestic Shifting'],
            ['international-shifting', 'International Shifting'],
            ['car-transportation-service', 'Car Transportation'],
            ['bike-transportation-service', 'Bike Transportation'],
            ['loading-and-unloading', 'Loading and Unloading'],
            ['packing-and-moving', 'Packing and Moving'],
            ['warehouse-and-storage-services', 'Warehouse and Storage'],
            ['reviews', 'Customer Reviews'],
            ['contact-us', 'Contact Us'],
            ['blog', 'Blog'],
            ['photo-gallery', 'Photo Gallery'],
            ['video-gallery', 'Video Gallery'],
            ['branch-address', 'Branch Addresses'],
            ['our-location', 'Our Locations'],
            ['why-choose-us', 'Why Choose Us'],
            ['mission-and-vision', 'Mission and Vision'],
            ['iba-approved-packers', 'IBA Approved Packers'],
            ['faqs', 'FAQs'],
            ['certificates', 'Certificates'],
            ['iso-certification', 'ISO Certification'],
            ['payment-mode', 'Payment Options'],
            ['award-gallery', 'Awards'],
            ['our-philosophy', 'Our Philosophy'],
            ['moving-guide', 'Moving Guide'],
            ['packing-material', 'Packing Material'],
            ['avoid-fraud-packers-and-movers', 'Avoid Fraud Packers and Movers'],
            ['privacy-policy', 'Privacy Policy'],
            ['terms-and-conditions', 'Terms and Conditions'],
            ['refund-policy', 'Refund Policy'],
            ['disclaimer', 'Disclaimer'],
        ];
    }

    /** Blog posts with the same slug rules as Blog::read(). */
    private function blog_posts() {
        $posts = [];
        try {
            $this->load->database();
            $rows = $this->db->order_by('b_id', 'desc')->get('blog')->result_array();
        } catch (Exception $e) {
            return $posts;
        }
        foreach ($rows as $row) {
            $slug = !empty($row['slug']) ? $row['slug'] : $this->blog_slug($row['title']);
            if ($slug === '') {
                continue;
            }
            $date = DateTime::createFromFormat('d/m/Y', isset($row['date']) ? $row['date'] : '');
            $posts[] = [
                'loc' => $this->base_url . '/blog/' . $slug,
                'title' => $row['title'],
                'lastmod' => $date ? $date->format('Y-m-d') : '',
            ];
        }
        return $posts;
    }

    private function blog_slug($text) {
        $text = strtolower($text);
        $text = preg_replace('~[^a-z0-9\s-]~', '', $text);
        $text = preg_replace('~[\s-]+~', '-', $text);
        return trim($text, '-');
    }

    private function branch_pages() {
        $pages = [];
        foreach (seo_branches() as $branch) {
            $loc = $this->branch_url($branch);
            $pages[$loc] = ['loc' => $loc, 'title' => 'Packers and Movers in ' . $branch['city'] . ', ' . $branch['state']];
        }
        return array_values($pages);
    }

    public function write_file() {
        $files = [
            FCPATH . 'sitemap.xml' => $this->generate_sitemap_xml(),
        ];
        foreach ($files as $path => $content) {
            if (file_put_contents($path, $content) === false) {
                show_error('Unable to write ' . basename($path), 500);
                return;
            }
        }

        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex');
        echo "Written:\n" . implode("\n", array_keys($files));
    }

    private function generate_sitemap_xml() {
        $urls = [];
        foreach ($this->static_pages() as $page) {
            $urls[] = ['loc' => $this->base_url . '/' . $page[0]];
        }
        foreach ($this->branch_pages() as $page) {
            $urls[] = ['loc' => $page['loc']];
        }
        foreach ($this->blog_posts() as $post) {
            $urls[] = ['loc' => $post['loc'], 'lastmod' => $post['lastmod']];
        }

        // Only real dates are written as <lastmod>; one identical date on every URL is ignored by Google.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $seen = [];
        foreach ($urls as $url) {
            if (isset($seen[$url['loc']])) {
                continue;
            }
            $seen[$url['loc']] = true;
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            if (!empty($url['lastmod'])) {
                $xml .= '    <lastmod>' . $url['lastmod'] . "</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return $xml;
    }
}
