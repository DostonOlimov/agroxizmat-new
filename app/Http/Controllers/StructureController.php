<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Contracts\View\View;

class StructureController extends Controller
{
    public function leadership(): View
    {
        return $this->staff('site.leadership', true);
    }

    public function departments(): View
    {
        return $this->staff('site.departments', false);
    }

    public function branches(): View
    {
        return view('site.branches', ['branches' => Branch::visible()->with('media')->get()]);
    }

    private function staff(string $title, bool $leaders): View
    {
        return view('site.staff', [
            'title' => __($title),
            'employees' => Employee::visible()->whereNull('branch_id')->where('is_leader', $leaders)->with(['media', 'biography'])->get(),
        ]);
    }
}
