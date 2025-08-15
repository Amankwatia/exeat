<?php

namespace App\Livewire\ExeatRequests;

use Livewire\Component;

class ListRequests extends Component
{
    use \Livewire\WithPagination;

    public $status = '';
    public $search = '';
    public $houseId = '';
    public $fromDate = '';
    public $toDate = '';
    public $securityStatus = '';

    protected $queryString = [
        'status' => ['except' => ''],
        'search' => ['except' => ''],
        'houseId' => ['except' => ''],
        'fromDate' => ['except' => ''],
        'toDate' => ['except' => ''],
        'securityStatus' => ['except' => ''],
    ];

    public function updated($propertyName)
    {
        $this->resetPage();
    }

    public function mount()
    {
        // If user is a housemaster, preselect their house
        if (auth()->user()->hasRole('housemaster')) {
            $this->houseId = auth()->user()->house_id;
        }
    }

    public function getExeatRequestsProperty()
    {
        $query = \App\Models\ExeatRequest::query()
            ->with(['student', 'house', 'approver', 'securityOfficer'])
            ->latest();

        // Filter by status
        if ($this->status) {
            $query->where('status', $this->status);
        }

        // Filter by house
        if ($this->houseId) {
            $query->where('house_id', $this->houseId);
        } elseif (auth()->user()->hasRole('housemaster')) {
            // Housemasters can only see their house's requests
            $query->where('house_id', auth()->user()->house_id);
        }

        // Filter by date range
        if ($this->fromDate) {
            $query->whereDate('departure_date', '>=', $this->fromDate);
        }
        if ($this->toDate) {
            $query->whereDate('return_date', '<=', $this->toDate);
        }

        // Filter by security status
        if ($this->securityStatus) {
            if ($this->securityStatus === 'pending_assessment') {
                // Show departed/returned requests without security assessment
                $query->whereIn('status', ['departed', 'returned'])
                    ->whereNull('security_status');
            } elseif ($this->securityStatus === 'assessed') {
                // Show requests with any security assessment
                $query->whereNotNull('security_status');
            } elseif ($this->securityStatus === 'not_applicable') {
                // Show requests that don't need assessment (not departed/returned)
                $query->whereNotIn('status', ['departed', 'returned']);
            } else {
                // Filter by specific security status (ontime/overstay)
                $query->where('security_status', $this->securityStatus);
            }
        }

        // Search
        if ($this->search) {
            $query->whereHas('student', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })->orWhere('reason', 'like', '%' . $this->search . '%');
        }

        return $query->paginate(10);
    }

    public $layout = 'layouts.app';

    public function render()
    {
        return view('livewire.exeat-requests.list-requests', [
            'exeatRequests' => $this->exeatRequests,
            'houses' => \App\Models\House::all(),
            'header' => 'Exeat Requests'
        ]);
    }
}
