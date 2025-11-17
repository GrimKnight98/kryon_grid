<?php

namespace App\View\Components\m_users;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class userForm extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.m_users.user-form');
    }
}
