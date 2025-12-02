<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
         // Số lượng cần tạo, có thể chỉnh tuỳ ý
        $totalRecords = 1000;

        // Disable query log để tránh tốn bộ nhớ
        DB::disableQueryLog();

        // Tạo dữ liệu mẫu bằng factory (Faker đã dùng unique cho email)
        Employee::factory()->count($totalRecords)->create();
    }
}