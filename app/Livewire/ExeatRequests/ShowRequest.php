<?php

namespace App\Livewire\ExeatRequests;

use Livewire\Component;

class ShowRequest extends Component
{
    public $exeatRequest;
    public $rejectionReason = '';
    public $notes = '';

    protected $rules = [
        'rejectionReason' => 'required_if:action,reject|string|min:5',
        'notes' => 'nullable|string',
    ];

    public function mount(\App\Models\ExeatRequest $exeatRequest)
    {
        $this->exeatRequest = $exeatRequest;
        $this->exeatRequest->load(['student', 'house', 'approver', 'logs.user']);
    }

    public function approve()
    {
        if (!auth()->user()->canApproveExeats()) {
            return;
        }

        $this->exeatRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        \App\Models\ExeatLog::log($this->exeatRequest, 'approved', auth()->user(), $this->notes);

        // TODO: Notify student and guardian

        session()->flash('success', 'Exeat request approved successfully.');
        return redirect()->route('exeat-requests.index');
    }

    public function reject()
    {
        if (!auth()->user()->canApproveExeats()) {
            return;
        }

        $this->validate();

        $this->exeatRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $this->rejectionReason,
        ]);

        \App\Models\ExeatLog::log($this->exeatRequest, 'rejected', auth()->user(), $this->rejectionReason);

        // TODO: Notify student and guardian

        session()->flash('success', 'Exeat request rejected successfully.');
        return redirect()->route('exeat-requests.index');
    }

    public function logDeparture()
    {
        if (!auth()->user()->hasRole('security')) {
            return;
        }

        $this->exeatRequest->update([
            'status' => 'departed',
        ]);

        \App\Models\ExeatLog::log($this->exeatRequest, 'departed', auth()->user(), $this->notes);

        session()->flash('success', 'Student departure logged successfully.');
        return redirect()->route('exeat-requests.index');
    }

    public function logReturn()
    {
        if (!auth()->user()->hasRole('security')) {
            return;
        }

        $this->exeatRequest->update([
            'status' => 'returned',
        ]);

        \App\Models\ExeatLog::log($this->exeatRequest, 'returned', auth()->user(), $this->notes);

        session()->flash('success', 'Student return logged successfully.');
        return redirect()->route('exeat-requests.index');
    }

    public $layout = 'layouts.app';

    public function render()
    {
        return view('livewire.exeat-requests.show-request', [
            'header' => 'View Exeat Request'
        ]);
    }
}
