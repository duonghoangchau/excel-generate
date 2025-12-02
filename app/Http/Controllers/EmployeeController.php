<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Exports\EmployeesExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10); // mặc định 10
        $employees = \App\Models\Employee::latest()->paginate($perPage)->appends(['per_page' => $perPage]);

        return view('employees.index', compact('employees', 'perPage'));
    }

    public function generate(Request $request) {
        $validated = $request->validate([
            'amount'=>'required|integer|min:1|max:5000',
        ], [
            'amount.required' => 'Vui lòng nhập số lượng.',
            'amount.interger' => 'Số lượng phải là số nguyên.',
            'amount.min' => 'Số lượng tối thiểu là 1.',
            'amount.max' => 'Số lượng tối đa alf 5000.',
        ]);

        $amount = (int) $validated['amount'];

        DB::disableQueryLog();
        Employee::factory()->count($amount)->create();

        return back()->with('success', "Đã tạo thêm {$amount} nhân viên mới");
    }

    /** Xuất Excel */
    public function export()
    {
        // app/Exports/EmployeesExport.php đã có sẵn
        return Excel::download(new EmployeesExport, 'employees.xlsx');
    }

    public function reset(){
        DB::disableQueryLog();
        Employee::truncate();
        return back()->with('success', 'Đã xóa toàn bộ dữ liệu');
    }
}
