<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Route;

class nav extends Component
{
    public $items;
    public $active;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->items = $this->prepareItems(config('nav'));
        $this->active = Route::currentRouteName();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.nav');
    }

    protected function prepareItems($items)
    {
        $user = Auth::user();

        foreach ($items as $key => $item) {
            // 1. إذا كان العنصر للأدمن فقط والمستخدم ليس أدمن -> احذفه
            if (isset($item['admin_only']) && $item['admin_only'] && $user->role !== 'admin') {
                unset($items[$key]);
                continue;
            }

            // 2. إذا كان للعنصر صلاحية معينة والمستخدم "لا" يملكها -> احذفه
            // لاحظي أضفنا علامة "!" قبل $user->can
            if (isset($item['ability']) && !$user->can($item['ability'])) {
                unset($items[$key]);
            }
        }
        return $items;
    }
}
