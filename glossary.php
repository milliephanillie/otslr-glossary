<?php
class OtslrGlossary {
    const GLOSSARY_URL = '';

    public function __construct() {
        add_action('init', [$this, 'register_routes']);
    }

    public function register_routes() {
        register_rest_route('otslr-glossary/v1', '/scrape', [
            'methods' => 'GET',
            'callback' => [$this, 'scrape_glossary'],
            'permission_callback' => [$this, 'validate_user'],
        ]);
    }

    public function scrape_glossary() {
        $html = file_get_contents(self::GLOSSARY_URL);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        $sections = $xpath->query('//div[@id="inner-slider"]/div[@class="letter-section"]');
        $posts = [];

        foreach($sections as $section) {
            $letter = $section->getElementsByTagName('span')[0]->nodeValue;
            $links = $section->getElementsByTagName('a');

            foreach($links as $link) {
                $posts[] = [
                    'title' => $link->nodeValue,
                    'slug' => $link->getAttribute('href'),
                    'letter' => $letter,
                ];
            }
        }

        return $posts;
    }

    public function insert_post() {

    }
    
}