<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class alert2 extends Component
{

    public $classes;

    /**
     * Create a new component instance.
     */
    public function __construct($type = 'info')
    {
        $classes = match($type) {
            'success' => 'bg-green-50 border-green-200 text-green-700',
            'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-700',
            'error' => 'bg-red-50 border-red-200 text-red-700',
            'info' => 'bg-blue-50 border-blue-200 text-blue-700',
            default => 'bg-blue-50 border-blue-200 text-blue-700'
        };
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert2');
    }
}
