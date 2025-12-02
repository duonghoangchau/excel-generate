<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Employee::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'QRCode',
            'Tên',
            'Email',
            'Type',
            'Chức vụ',
            'Công ty',
            'Miền',
            'Số điện thoại',
            'Địa chỉ',
            'Created At',
            'Updated At',
        ];
    }
}