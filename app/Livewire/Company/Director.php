<?php

namespace App\Livewire\Company;

use Livewire\Component;
use App\Models\Director as DirectorModel;
use App\Models\Company;


class Director extends Component

{
    public $name, $email, $phone_number, $number_of_shares;
    public $company_id;
    public $company;


    protected $rules = [
        'name' => 'required|string|min:3',
        'email' => 'required|email',
        'phone_number' => 'required|string|min:10',
        'number_of_shares' => 'required|integer|min:1',
        'company_id' => 'required|exists:companies,id',
    ];

    public function updated($property)
    {
        $this->validateOnly($property);
    }


    public function mount($company_id)
{
    $this->company_id = $company_id;
    $this->company = Company::findOrFail($company_id);
}


    public function submit()
    {

        DirectorModel::create([
            'company_id' => $this->company_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'shares' => $this->number_of_shares,
        ]);

        session()->flash('success', 'Investor successfully registered.');

        $this->reset();
    }
  public function render()
{
    return view('livewire.company.director');
}
}
