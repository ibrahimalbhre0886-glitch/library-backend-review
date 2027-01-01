<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\LoanStoreRequest;
use App\Http\Resources\Admin\LoanResource;
use App\QueryFilters\LoanFilter;
use App\Services\Loans\LoanService;

class LoanController extends Controller
{
    public function __construct(protected LoanService $loanService) {}

    public function index(LoanFilter $filters)
    {
        return LoanResource::collection(
            $this->loanService->getMyLoans(auth()->id(), $filters)
        );
    }

    public function store(LoanStoreRequest $request)
    {
        $loan = $this->loanService->createLoan(
            $request->validated(),
            auth()->id()
        );

        return new LoanResource($loan);
    }

    public function show(int $id)
    {
        return new LoanResource(
            $this->loanService->getMyLoanById($id, auth()->id())
        );
    }

    public function receive(int $id)
    {
        return new LoanResource(
            $this->loanService->receiveLoan($id, auth()->id())
        );
    }
}