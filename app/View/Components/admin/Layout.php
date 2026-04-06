<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Layout extends Component
{
    public $title;

    public function __construct($title = 'Dashboard')
    {
        $this->title = $title;
    }

    public function render(): View|Closure|string
    {
        return view('components.admin.layout');
    }
}
