<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sitemap extends MX_Controller
{
    public function index()
    {
        $this->write_file();
    }

    public function write_file()
    {
        $this->load->helper('pm_city_lookup');
        $xml = $this->generate_sitemap_xml();
        if (file_put_contents(FCPATH . 'sitemap.xml', $xml, LOCK_EX) === false) {
            show_error('Unable to write sitemap.xml file.', 500);
            return;
        }
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Sitemap written.';
    }

    private function generate_sitemap_xml()
    {
        $paths = [
            '', 'madhya-pradesh', 'about-us', 'household-shifting',
            'office-shifting', 'local-shifting', 'domestic-shifting', 'international-shifting',
            'car-transportation-service', 'bike-transportation-service', 'loading-and-unloading', 'packing-and-moving',
            'warehouse-and-storage-services', 'reviews', 'contact-us', 'blog',
            'photo-gallery', 'video-gallery', 'branch-address', 'our-location',
            'why-choose-us', 'mission-and-vision', 'iba-approved-packers', 'faqs',
            'certificates', 'iso-certification', 'payment-mode', 'award-gallery',
            'our-philosophy', 'privacy-policy', 'terms-and-conditions', 'refund-policy',
            'disclaimer', 'moving-guide', 'packing-material', 'avoid-fraud-packers-and-movers',
            'sitemap',
            'delhi', 'haryana', 'indore/vijay-nagar',
        ];
        // Use the actual PHP data, excluding commented-out entries and retired aliases.
        foreach (['madhya-pradesh', 'haryana', 'delhi'] as $state) {
            foreach (pm_known_city_slugs($state) as $city => $unused) {
                $this->add_city($paths, $state, $city);
            }
        }
        foreach (pm_branches() as $branch) {
            $this->add_city($paths, $branch['state'], pm_slug($branch['city']));
        }
        foreach (['uttar-pradesh' => ['kanpur'], 'rajasthan' => ['udaipur', 'jodhpur']] as $state => $cities) {
            foreach ($cities as $city) {
                $this->add_city($paths, $state, $city);
            }
        }

        $this->load->database();
        $this->load->helper('pm_blog');
        foreach (pm_blog_posts($this->db) as $post) {
            $paths[] = 'blog/' . $post['slug'];
        }

        // Regenerating the file does not mean that every page changed today.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (array_unique($paths) as $path) {
            $url = 'https://vpmaxpackersandmovers.com/' . $path;
            $xml .= '  <url><loc>' . htmlspecialchars($url, ENT_XML1, 'UTF-8') . "</loc></url>\n";
        }
        return $xml . "</urlset>\n";
    }

    private function add_city(&$paths, $state, $city)
    {
        if (!$city || pm_city_alias($state, $city) || pm_city_noindex($state, $city) || !pm_city_exists($city, $state)) {
            return;
        }
        $paths[] = $state === 'chandigarh' ? 'chandigarh/' . $city : $city . '-packers-movers-' . $state;
    }
}
