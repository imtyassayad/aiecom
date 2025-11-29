<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\DashboardWidget;
use Illuminate\Support\Facades\Auth;

class DashboardGrid extends Component
{
    public $widgets = [];

    protected $listeners = ['widgetPinned' => 'refreshWidgets'];

    public function mount()
    {
        $this->refreshWidgets();
    }

    public function refreshWidgets()
    {
        $this->widgets = DashboardWidget::where('user_id', Auth::id() ?? 1)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function deleteWidget($id)
    {
        $widget = DashboardWidget::find($id);
        if ($widget && $widget->user_id == (Auth::id() ?? 1)) {
            $widget->delete();
            $this->refreshWidgets();
        }
    }

    public function render()
    {
        return view('livewire.dashboard-grid');
    }
}
