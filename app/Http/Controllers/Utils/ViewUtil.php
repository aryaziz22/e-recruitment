<?php

namespace App\Http\Controllers\Utils;

class ViewUtil
{
    public static function HtmlAttrExtra($option = []) {
        $string = '';
        if (is_array($option) && !empty($option))
            foreach ($option as $attr => $value) {
                if (!is_int($attr)) {
                    $string .= $attr . '="';
                    $string .= $value . '"';
                } else {
                    $string .= $value . ' ';
                }

            }
        return $string;
    }

    public static function dashesToCamelCase($string, $capitalizeFirstCharacter = false) {

        $str = str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));

        if (!$capitalizeFirstCharacter) {
            $str[0] = strtolower($str[0]);
        }

        return $str;
    }
}
