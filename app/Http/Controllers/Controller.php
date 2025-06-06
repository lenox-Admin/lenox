<?php

namespace App\Http\Controllers;


class Controller
{

    public $theme = '';

    public function __construct()
    {
        $selected_theme = get_option('default_theme');

        if (($selected_theme == 'default_theme') || $selected_theme == 'classic') {
            $this->theme = 'theme.';
        } else {
            $this->theme = 'theme.'.$selected_theme.'.';
        }

    }
}
