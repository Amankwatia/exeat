<?php

namespace App\Livewire\ExeatRequests;

use Livewire\Component;
use App\Models\User;

class CreateRequest extends Component
{
    public $student_id;
    public $reason;
    public $details;
    public $departure_date;
    public $return_date;
    public $destination;
    public $guardian_name;
    public $guardian_phone;
    public $guardian_email;

    public $students = [];

    public function mount()
    {
        $user = auth()->user();

        // If user is a student, auto-select themselves
        if ($user->role === 'student') {
            $this->student_id = $user->id;
        }

        // Load students based on user role
        if (in_array($user->role, ['housemaster', 'senior_housemaster']) && $user->house_id) {
            // Housemasters can create requests for students in their house
            $this->students = User::where('role', 'student')
                ->where('house_id', $user->house_id)
                ->orderBy('name')
                ->get();
        } elseif (in_array($user->role, ['administrator', 'head', 'assistant_head'])) {
            // Administrators can create requests for any student
            $this->students = User::where('role', 'student')
                ->with('house')
                ->orderBy('name')
                ->get();
        } elseif ($user->role === 'student') {
            // Students can only create requests for themselves
            $this->students = collect([$user]);
        }
    }

    protected function rules()
    {
        $user = auth()->user();

        $rules = [
            'reason' => 'required|string|min:5',
            'details' => 'nullable|string',
            'departure_date' => 'required|date|after:now',
            'return_date' => 'required|date|after:departure_date',
            'destination' => 'required|string',
            'guardian_name' => 'required|string',
            'guardian_phone' => 'required|string',
            'guardian_email' => 'nullable|email',
        ];

        // Only require student_id selection for non-students
        if ($user->role !== 'student') {
            $rules['student_id'] = 'required|exists:users,id';
        }

        return $rules;
    }

    public function submit()
    {
        $this->validate();

        $user = auth()->user();

        // Determine student_id based on user role
        if ($user->role === 'student') {
            $student_id = $user->id;
            $house_id = $user->house_id;
        } else {
            $student = User::find($this->student_id);
            $student_id = $student->id;
            $house_id = $student->house_id;
        }

        $exeatRequest = \App\Models\ExeatRequest::create([
            'student_id' => $student_id,
            'house_id' => $house_id,
            'reason' => $this->reason,
            'details' => $this->details,
            'departure_date' => $this->departure_date,
            'return_date' => $this->return_date,
            'destination' => $this->destination,
            'guardian_name' => $this->guardian_name,
            'guardian_phone' => $this->guardian_phone,
            'guardian_email' => $this->guardian_email,
            'status' => 'pending',
        ]);

        \App\Models\ExeatLog::log($exeatRequest, 'created', auth()->user());

        session()->flash('success', 'Exeat request submitted successfully.');

        // Notify the housemaster
        if ($exeatRequest->house->housemaster) {
            // TODO: Implement notification
        }

        return redirect()->route('exeat-requests.show', $exeatRequest);
    }

    public $layout = 'layouts.app';

    public function render()
    {
        $user = auth()->user();

        $header = match ($user->role) {
            'student' => 'Create Exeat Request',
            'housemaster', 'senior_housemaster' => 'Create Exeat Request for Student',
            default => 'Create Exeat Request (Admin)',
        };

        return view('livewire.exeat-requests.create-request', [
            'header' => $header
        ]);
    }
}
