<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class LandingLayout extends Component
{
    public string $title;

    public function __construct(string $title = 'Landing Page')
    {
        $this->title = $title;
    }

    public function render(): View
    {
        // arahkan ke folder layoutLanding bukan components
        return view('layoutLanding.main');
    }
}
