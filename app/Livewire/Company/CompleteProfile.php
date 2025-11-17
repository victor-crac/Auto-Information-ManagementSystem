<?php


namespace App\Livewire\Company;

use Livewire\Component;
use Illuminate\Validation\Rules\Enum;
use App\Models\Company;
use App\CompanyCategory;
use Illuminate\Support\Facades\Auth;

class CompleteProfile extends Component
{
    public $name;
    public $email;
    public $license_number;
    public $registration_number;
    public $website;
    public $contact_phone;
    public $physical_address;
    public $category;
    public $district_id;
    public $membership_start_date;
    public $tourism_start_date;
    public $paid_up_year;
    public $additional_notes;

    public function mount()
    {
        $company = Auth::user()->company;

        if ($company) {
            $this->name = $company->name;
            $this->email = $company->email;
            $this->license_number = $company->license_number;
            $this->registration_number = $company->registration_number;
            $this->website = $company->website;
            $this->contact_phone = $company->contact_phone;
            $this->physical_address = $company->physical_address;
            $this->category = $company->category;
            $this->district_id = $company->district_id;
            $this->membership_start_date = $company->membership_start_date;
            $this->tourism_start_date = $company->tourism_start_date;
            $this->paid_up_year = $company->paid_up_year;
            $this->additional_notes = $company->additional_notes;
        }
    }

    public function submit()
    {
        $data = $this->validate([
            'license_number' => 'nullable|string|max:100',
            'registration_number' => 'nullable|string|max:100',
            'website' => 'nullable|url',
            'contact_phone' => 'nullable|string|max:20',
            'physical_address' => 'required|string|max:255',
            'category' => ['required', new Enum(CompanyCategory::class)],
            // 'district_id' => 'required|integer|exists:districts,id',
            'membership_start_date' => 'required|date',
            'tourism_start_date' => 'nullable|date',
            'paid_up_year' => 'nullable|integer|min:2000|max:' . date('Y'),
            'additional_notes' => 'nullable|string|max:1000',
        ]);


    $data['profile_completed'] = true;
    $company = Auth::user()->company;
    if (!$company) {
        session()->flash('error', 'No company associated with this user.');
        return redirect()->route('dashboard');
    }

    $company->update($data);

    session()->flash('success', 'Profile updated successfully.');
    return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.company.complete-profile');
    }
}
