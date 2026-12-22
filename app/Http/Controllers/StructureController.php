<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Contracts\View\View;

class StructureController extends Controller
{
    public function leadership(): View
    {
        return view('site.leadership', [
            'employees' => Employee::visible()->whereNull('branch_id')->with(['media', 'biography'])->get(),
        ]);
    }

    public function branches(): View
    {
        return view('site.branches', ['branches' => Branch::visible()->with('media')->get()]);
    }
}
