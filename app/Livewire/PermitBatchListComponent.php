<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PermitBatch;
use Illuminate\Support\Facades\Auth;


class PermitBatchListComponent extends Component
{

        public function render()
    {
        // Only show to paid users
        $user = Auth::user();

        // if (!$user->is_paid_member) {
        //     abort(403, 'You must be a paid member to access permit listings.');
        // }

        $permitBatches = PermitBatch::where('remaining_quantity', '>', 0)
            ->orderBy('valid_from')
            ->get();

         return view('livewire.permit-batch-list-component', [
            'permitBatches' => $permitBatches,
        ]);
    }
}
