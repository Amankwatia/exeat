<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ExeatRequest;

class SecurityRemarks extends Component
{
    public ExeatRequest $exeatRequest;
    public $security_status;
    public $security_remarks;
    public $showForm = false;

    public function mount(ExeatRequest $exeatRequest)
    {
        $this->exeatRequest = $exeatRequest;
        $this->security_status = $exeatRequest->security_status;
        $this->security_remarks = $exeatRequest->security_remarks;
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
    }

    public function saveRemarks()
    {
        $this->validate([
            'security_status' => 'required|in:ontime,overstay',
            'security_remarks' => 'nullable|string|max:500',
        ]);

        $this->exeatRequest->update([
            'security_status' => $this->security_status,
            'security_remarks' => $this->security_remarks,
            'security_officer_id' => auth()->id(),
            'security_updated_at' => now(),
        ]);

        $this->showForm = false;
        session()->flash('message', 'Security remarks updated successfully.');

        // Refresh the component data
        $this->exeatRequest->refresh();
    }

    public function render()
    {
        return view('livewire.security-remarks', [
            'statusOptions' => ExeatRequest::getSecurityStatusOptions(),
        ]);
    }
}
