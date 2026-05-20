<?php

namespace App\View\Components\Layouts;

use Illuminate\View\Component;
use Illuminate\View\View;

class User extends Component
{
    public function __construct(
        public string $title = 'PerpusApp'
    ) {}

    public function render(): View
    {
        return view('layouts.user');
    }
}
