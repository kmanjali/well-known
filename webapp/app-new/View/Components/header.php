<?php

namespace App\View\Components;

use Illuminate\View\Component;

class header extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $siteinfo;
    public $title;
    public $description;
    public $keywords;
    public function __construct($siteinfo,$title,$description,$keywords)
    {
        $this->siteinfo = $siteinfo;
        $this->title = $title;
        $this->description = $description;
        $this->keywords = $keywords;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    
    public function render()
    {
        return view('components.header');
    }
}
