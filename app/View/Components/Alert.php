<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert extends Component
{
    public $type;
    public $message;
    
    /**
     * Create a new component instance.
     *
     * @param  string  $type
     * @param  string  $message
     * @return void
     */
    public function __construct($type = 'info', $message = '')
    {
        $this->type = $type;
        $this->message = $message;
    }
    
    /**
     * Get the alert background color based on type.
     *
     * @return string
     */
    public function getBackgroundColor()
    {
        return match($this->type) {
            'success' => '#d4edda',
            'warning' => '#fff3cd',
            'danger' => '#f8d7da',
            'info' => '#d1ecf1',
            default => '#e2e3e5',
        };
    }
    
    /**
     * Get the alert text color based on type.
     *
     * @return string
     */
    public function getTextColor()
    {
        return match($this->type) {
            'success' => '#155724',
            'warning' => '#856404',
            'danger' => '#721c24',
            'info' => '#0c5460',
            default => '#383d41',
        };
    }
    
    /**
     * Get the alert border color based on type.
     *
     * @return string
     */
    public function getBorderColor()
    {
        return match($this->type) {
            'success' => '#c3e6cb',
            'warning' => '#ffeaa7',
            'danger' => '#f5c6cb',
            'info' => '#bee5eb',
            default => '#d6d8db',
        };
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('components.alert');
    }
}