@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- thông báo tạo dữ liệu thành công --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Thanh tiêu đề + nút Export + form Generate --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <h2 class="mb-0">📋 Danh sách nhân viên</h2>

        <div class="d-flex flex-wrap gap-2">
            {{-- Form generate dữ liệu --}}
            <form method="POST" action="{{ route('employees.generate') }}" class="d-flex align-items-center gap-2">
                @csrf
                <label class="mb-0" for="amountInput">Tạo mới:</label>
                <input type="number" name="amount" id="amountInput" class="form-control w-auto"
                       placeholder="100" min="1" max="5000" required>
                <button type="submit" class="btn btn-primary">➕ Create</button>
            </form>

            {{-- Nút export Excel --}}
            <a href="{{ route('export.employees') }}" class="btn btn-success">
                📤 Xuất Excel
            </a>

            {{-- Nút reset --}}
            <form method="POST" action="{{ route('employess.reset') }}"
                onsubmit="return confirm('Xóa Tất Cả Dữ Liệu ?');">
                @csrf
                <button type="submit" class="btn btn-danger">
                    🗑️ Reset dữ liệu
                </button>
            </form>
        </div>
    </div>

    {{-- Bảng nhân viên --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-nowrap">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>QRCode</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Chức vụ</th>
                    <th>Công ty</th>
                    <th>Miền</th>
                    <th>SĐT</th>
                    <th>Địa chỉ</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $emp)
                    <tr>
                        <td>{{ $emp->id }}</td>
                        <td>{{ $emp->qrcode }}</td>
                        <td>{{ $emp->name }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>{{ $emp->type }}</td>
                        <td>{{ $emp->position }}</td>
                        <td>{{ $emp->company }}</td>
                        <td>{{ $emp->region }}</td>
                        <td>{{ $emp->phone }}</td>
                        <td>{{ $emp->address }}</td>
                        <td>{{ optional($emp->created_at)->format('d/m/Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted">Không có nhân viên nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Phân trang + chọn số dòng --}}
    <div class="d-flex justify-content-between align-items-center mt-4 flex-column flex-md-row gap-2">
        <div>
            {{ $employees->appends(['per_page' => $perPage])->links() }}
        </div>

        <form method="GET" action="{{ route('employees.index') }}" class="d-flex align-items-center">
            <label for="perPageSelect" class="me-2 mb-0">Hiển thị:</label>
            <select name="per_page" id="perPageSelect" class="form-select w-auto" onchange="this.form.submit()">
                @foreach([10, 25, 50, 100] as $size)
                    <option value="{{ $size }}" {{ $perPage == $size ? 'selected' : '' }}>{{ $size }}</option>
                @endforeach
            </select>
            <span class="ms-2">dòng / trang</span>
        </form>
    </div>
</div>
@endsection
