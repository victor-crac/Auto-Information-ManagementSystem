<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\CompanyInvitationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class CreateCompany extends Component
{
    public $company_name;
    public $email;
    public string $category = '';

    public function submit()
    {
        $this->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'category' => 'required|string|in:Full Member,Associate Member,Corporate Member', // match enum values
]);


        $password = Str::random(10);

        $user = User::create([
            'name' => $this->company_name,
            'email' => $this->email,
            'password' => Hash::make($password),
        ]);

        $company = Company::create([
            'name' => $this->company_name,
            'email' => $this->email,
            'auto_number' => 'TEMP-' . random_int(1000, 9999), // Temporary placeholder
             'category' => $this->category,
        ]);

        // Link company to user
        $user->company()->associate($company)->save();

        // Send invitation email with login credentials
        try {
            Mail::to($this->email)->send(new CompanyInvitationMail($user, $company, $password));

            session()->flash('success', 'Company registered successfully and invitation email sent to ' . $this->email);
        } catch (\Exception $e) {
            // Log the error but still show success for company creation
            Log::error('Failed to send invitation email: ' . $e->getMessage());

            session()->flash('success', 'Company registered successfully. However, there was an issue sending the invitation email. Please contact the company directly.');
        }

        $this->reset();
    }


    public function render()
    {
        return view('livewire.admin.create-company');
    }
}
