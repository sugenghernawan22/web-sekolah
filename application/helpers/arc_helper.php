<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('pretty_date')) {

    function pretty_date($date = '', $format = '', $timezone = TRUE) {
        $date_str = strtotime($date);

        if (empty($format)) {
            $date_pretty = date('l, d/m/Y H:i', $date_str);
        } else {
            $date_pretty = date($format, $date_str);
        }

        if ($timezone) {
            $date_pretty .= ' WIB';
        }

        $date_pretty = str_replace('Sunday', 'Minggu', $date_pretty);
        $date_pretty = str_replace('Monday', 'Senin', $date_pretty);
        $date_pretty = str_replace('Tuesday', 'Selasa', $date_pretty);
        $date_pretty = str_replace('Wednesday', 'Rabu', $date_pretty);
        $date_pretty = str_replace('Thursday', 'Kamis', $date_pretty);
        $date_pretty = str_replace('Friday', 'Jumat', $date_pretty);
        $date_pretty = str_replace('Saturday', 'Sabtu', $date_pretty);

        $date_pretty = str_replace('January', 'Januari', $date_pretty);
        $date_pretty = str_replace('February', 'Februari', $date_pretty);
        $date_pretty = str_replace('March', 'Maret', $date_pretty);
        $date_pretty = str_replace('April', 'April', $date_pretty);
        $date_pretty = str_replace('May', 'Mei', $date_pretty);
        $date_pretty = str_replace('June', 'Juni', $date_pretty);
        $date_pretty = str_replace('July', 'Juli', $date_pretty);
        $date_pretty = str_replace('August', 'Agustus', $date_pretty);
        $date_pretty = str_replace('September', 'September', $date_pretty);
        $date_pretty = str_replace('October', 'Oktober', $date_pretty);
        $date_pretty = str_replace('November', 'November', $date_pretty);
        $date_pretty = str_replace('December', 'Desember', $date_pretty);

        return $date_pretty;
    }

    if (!function_exists('template_media_url')) {

        function template_media_url($name = '') {
            return base_url('media/templates/' . config_item('template') . '/' . $name);
        }

    }

    if (!function_exists('upload_url')) {

        function upload_url($name = '') {
            if (stristr($name, '://') !== FALSE) {
                return $name;
            } else {
                return base_url('uploads/' . $name);
            }
        }

    }

    if (!function_exists('media_url')) {

        function media_url($name = '') {
            return base_url('media/' . $name);
        }

    }
}

if (! function_exists('idr_format')){
    function idr_format($param = '')
    {
        return 'Rp. ' . number_format($param, 0, '.', '.') . ',-';
    }
}

if ( ! function_exists('posts_url')){
    function posts_url($posts = array())
    {
            return site_url('posts/detail/'.$posts['posts_id'].'/'.url_title($posts['posts_title'], '-', TRUE).'.html');
    }
}

if (!function_exists('getCell')) {
    function getCell($cell) {
        $letters = array_combine(range(1,26), range('a', 'z'));
        $result = $letters[$cell]; 
        return $result;
    }
}

if (!function_exists('get_day_name')) {
    function get_day_name($day_index) {
        switch ($day_index) {
            case 1:
                return 'Senin';
            case 2:
                return 'Selasa';
            case 3:
                return 'Rabu';
            case 4:
                return 'Kamis';
            case 5:
                return 'Jumat';
            case 6:
                return 'Sabtu';
            case 7:
                return 'Minggu';
            default:
                return 'Hari tidak valid';
        }
    }
}

if (!function_exists('generate_day_options')) {
    function generate_day_options($selected_day = '') {
        $options = '';
        for ($i = 1; $i <= 7; $i++) {
            $day_name = get_day_name($i);
            $selected = ($day_name === $selected_day) ? 'selected' : '';
            $options .= '<option value="' . $day_name . '" ' . $selected . '>' . $day_name . '</option>';
        }
        return $options;
    }
}

if (!function_exists('cal_umur')) {

    function cal_umur($data = '') {
        try {
            $lahir = new DateTime($data);
        } catch (Exception $e) {
            return false;
        }
        
        $today = new DateTime();
        $diff = $today->diff($lahir);

        return $diff;
    }
}

if (!function_exists('slugify')) {
    function slugify($text)
    {
        // Replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);

        // Transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

        // Remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        // Trim
        $text = trim($text, '-');

        // Remove duplicate -
        $text = preg_replace('~-+~', '-', $text);

        // Lowercase
        $text = strtolower($text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }
}

?>
