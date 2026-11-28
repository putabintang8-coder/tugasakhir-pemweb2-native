<?php

namespace App\Http\Controllers;

use App\Http\Requests\{BorrowRequest, DispositionRequest, LoanTransitionRequest};
use App\Models\{Archive, Loan};
use App\Services\ArchiveLifecycle;
use Illuminate\Support\Facades\Gate;

class OperationsController
{
    public function loans()
    {
        $loans = Loan::with(['archive'=>fn ($q) => $q->visibleTo(auth()->user()), 'borrower','approver']);
        if (!Gate::allows('processLoans')) {
            $loans->where('borrower_id', auth()->id());
        }
        return view('operations.loans', ['loans'=>$loans->latest('id')->paginate(20)]);
    }

    public function borrow(Archive $archive, BorrowRequest $request, ArchiveLifecycle $service)
    {
        $service->borrow($archive, $request->validated());
        return to_route('loans')->with('status','Peminjaman berhasil diajukan.');
    }

    public function transition(Loan $loan, LoanTransitionRequest $request, ArchiveLifecycle $service)
    {
        $service->transition($loan, $request->validated('status'));
        return to_route('loans')->with('status','Status peminjaman diperbarui.');
    }

    public function disposition(ArchiveLifecycle $service)
    {
        return view('operations.disposition', ['items'=>$service->proposals()->with('classification.retentionSchedule')->orderBy('retention_end_date')->paginate(20)]);
    }

    public function decide(Archive $archive, DispositionRequest $request, ArchiveLifecycle $service)
    {
        $service->decide($archive, $request->validated());
        return to_route('disposition')->with('status','Keputusan penyusutan tersimpan.');
    }
}
