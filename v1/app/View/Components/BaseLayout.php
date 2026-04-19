<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class BaseLayout extends Component
{
    public function __construct(
        public string $variant = 'app',
        public string $wrapperClass = 'min-h-screen app-shell',
        public string $mainClass = ''
    ) {
    }

    public function render(): View
    {
        return view('layouts.base');
    }
}
