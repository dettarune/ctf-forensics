<?php

namespace App\View\Components\Admin;

use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use Closure;

class Header extends Component
{
    public string $judul;

    public function __construct($judul = 'Dashboard')
    {
        $this->judul = $judul;
    }

    public function render(): View|Closure|string
    {
        return view('components.admin.header');
    }
}
