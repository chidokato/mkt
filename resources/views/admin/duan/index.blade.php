@extends('account.layout.index')

@section('content')
<div class="content container-fluid">
  <div class="page-header">
    <div class="row align-items-end">
      <div class="col-sm mb-2 mb-sm-0">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-no-gutter">
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="./">Trang chủ</a></li>
            <li class="breadcrumb-item">Cấu hình</li>
            <li class="breadcrumb-item active" aria-current="page">Quản lý dự án</li>
          </ol>
        </nav>
        <h1 class="page-header-title">Quản lý dự án</h1>
      </div>
    </div>
  </div>

  <div class="card mb-3 bg-transparent-mobile">
    <div class="card-header bg-white mb-2 mb-md-0" style="border-radius: 16px;">
      <div class="row align-items-center flex-grow-1">
        <div class="col-lg-7 mb-2 mb-lg-0">
          <form method="post" action="{{ route('duan.store') }}" class="form-row align-items-center" style="margin-left: -4px; margin-right: -4px;">
            @csrf
            <div class="col-12 col-sm-6 mb-2 mb-sm-0" style="padding: 0 4px;">
              <input class="form-control form-control-sm" type="text" name="name" placeholder="Thêm dự án mới..." required style="height: 38px;">
            </div>
            <div class="col-7 col-sm-3 mb-0" style="padding: 0 4px;">
              <select name="rate" class="form-control form-control-sm" style="height: 38px;">
                <option value="">-- Hỗ trợ --</option>
                <option value="100">100%</option>
                <option value="95">95%</option>
                <option value="90">90%</option>
                <option value="80">80%</option>
                <option value="70">70%</option>
                <option value="60">60%</option>
                <option value="50">50%</option>
                <option value="30">30%</option>
                <option value="0">0%</option>
              </select>
            </div>
            <div class="col-5 col-sm-auto" style="padding: 0 4px;">
              <button type="submit" class="btn btn-sm btn-primary w-100" style="height: 38px;">
                <i class="tio-add mr-1"></i> Thêm
              </button>
            </div>
          </form>
        </div>

        <div class="col-lg-5">
          <form action="{{ url()->current() }}" method="GET" class="d-flex justify-content-lg-end align-items-center" style="gap: 6px;">
            <input type="text" id="quickSearch" class="form-control form-control-sm flex-grow-1" placeholder="Tìm kiếm nhanh..." style="max-width: 100%; height: 38px;">
            <select class="form-control form-control-sm flex-shrink-0" name="per_page" onchange="this.form.submit()" style="width: 76px; height: 38px;">
              <option value="10" {{ request()->per_page == 10 ? 'selected' : '' }}>10</option>
              <option value="20" {{ request()->per_page == 20 ? 'selected' : '' }}>20</option>
              <option value="50" {{ request()->per_page == 50 ? 'selected' : '' }}>50</option>
              <option value="100" {{ request()->per_page == 100 ? 'selected' : '' }}>100</option>
            </select>
          </form>
        </div>
      </div>
    </div>

    <!-- Mobile Cards (< 768px) -->
    <div class="d-block d-md-none" id="duanMobileList">
      @forelse($posts as $val)
        <div class="card border-0 mb-2 duan-mobile-card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(15,23,42,0.04);">
          <div class="card-body" style="padding: 10px 12px;">
            <div class="d-flex justify-content-between align-items-start" style="gap: 8px;">
              <div class="min-w-0">
                <div class="font-weight-bold text-dark" style="font-size: 13.5px;">{{ $val->name }}</div>
                <div class="text-muted" style="font-size: 11px; margin-top: 2px;">
                  {{ $val->User?->yourname ?? '---' }} • {{ date_format($val->updated_at, "d/m/Y") }}
                </div>
              </div>
              <form action="{{ route('duan.destroy', [$val->id]) }}" method="POST" class="d-inline flex-shrink-0">
                @method('DELETE')
                @csrf
                <button type="submit" class="btn btn-xs btn-soft-danger" onclick="return confirm('Bạn muốn xóa bản ghi ?')" style="border-radius: 8px; padding: 4px 8px;">
                  <i class="tio-delete-outlined"></i>
                </button>
              </form>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-2 pt-2" style="border-top: 1px solid #f1f5f9;">
              <span class="text-muted" style="font-size: 12px;">Hỗ trợ MKT:</span>
              <select class="form-control form-control-sm rate-select" style="width: 110px; height: 32px; font-size: 12px;" data-id="{{ $val->id }}">
                <option value="">...</option>
                <option value="100" {{ $val->rate == '100' ? 'selected' : '' }}>100%</option>
                <option value="95" {{ $val->rate == '95' ? 'selected' : '' }}>95%</option>
                <option value="90" {{ $val->rate == '90' ? 'selected' : '' }}>90%</option>
                <option value="80" {{ $val->rate == '80' ? 'selected' : '' }}>80%</option>
                <option value="70" {{ $val->rate == '70' ? 'selected' : '' }}>70%</option>
                <option value="60" {{ $val->rate == '60' ? 'selected' : '' }}>60%</option>
                <option value="50" {{ $val->rate == '50' ? 'selected' : '' }}>50%</option>
                <option value="30" {{ $val->rate == '30' ? 'selected' : '' }}>30%</option>
                <option value="0" {{ $val->rate == '0' ? 'selected' : '' }}>0%</option>
              </select>
            </div>
          </div>
        </div>
      @empty
        <div class="card border-0 p-4 text-center text-muted" style="border-radius: 14px;">Chưa có dữ liệu dự án.</div>
      @endforelse
    </div>

    <div class="table-responsive d-none d-md-block">
      @if(count($posts) > 0)
      <table id="duanTable" class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
        <thead class="thead-light">
          <tr>
            <th>Tên dự án</th>
            <th>Hỗ trợ MKT</th>
            <th>Cập nhật</th>
            <th>Người tạo</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach($posts as $val)
          <tr>
            <td>{{ $val->name }}</td>
            <td>
              <select class="form-control form-control-sm rate-select" style="width: 100px;" data-id="{{ $val->id }}">
                <option value="">...</option>
                <option value="100" {{ $val->rate == '100' ? 'selected' : '' }}>100%</option>
                <option value="95" {{ $val->rate == '95' ? 'selected' : '' }}>95%</option>
                <option value="90" {{ $val->rate == '90' ? 'selected' : '' }}>90%</option>
                <option value="80" {{ $val->rate == '80' ? 'selected' : '' }}>80%</option>
                <option value="70" {{ $val->rate == '70' ? 'selected' : '' }}>70%</option>
                <option value="60" {{ $val->rate == '60' ? 'selected' : '' }}>60%</option>
                <option value="50" {{ $val->rate == '50' ? 'selected' : '' }}>50%</option>
                <option value="30" {{ $val->rate == '30' ? 'selected' : '' }}>30%</option>
                <option value="0" {{ $val->rate == '0' ? 'selected' : '' }}>0%</option>
              </select>
            </td>
            <td>{{ date_format($val->updated_at, "d/m/Y") }}</td>
            <td>{{ $val->User?->yourname }}</td>
            <td class="text-right">
              <form action="{{ route('duan.destroy', [$val->id]) }}" method="POST" class="d-inline">
                @method('DELETE')
                @csrf
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn muốn xóa bản ghi ?')">Xóa</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
      <div class="p-4 text-center text-muted">Chưa có dữ liệu dự án.</div>
      @endif
    </div>

    @if(count($posts) > 0)
    <div class="card-footer d-flex justify-content-center justify-content-md-between align-items-center flex-wrap bg-transparent-mobile border-0 border-md-top">
      <div class="text-muted small mb-2 mb-sm-0 text-center w-100 w-md-auto">
        Hiển thị {{ $posts->firstItem() }} - {{ $posts->lastItem() }} trên tổng {{ $posts->total() }} dự án
      </div>
      <div>
        {{ $posts->appends(request()->all())->onEachSide(1)->links() }}
      </div>
    </div>
    @endif
  </div>
</div>
@endsection

@section('js')
<script>
$(document).on('change', '.rate-select', function () {
    let id = $(this).data('id');
    let rate = $(this).val();

    $.ajax({
        url: "{{ route('duan.updateRate') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id,
            rate: rate
        },
        success: function (response) {
            if (response.success) {
                Swal.fire({
                    toast: true,
                    position: 'bottom-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: xhr.responseJSON?.message || 'Có lỗi xảy ra!',
                confirmButtonText: 'Đã hiểu'
            });
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const search = document.getElementById("quickSearch");
    if (!search) return;

    search.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            return false;
        }
    });

    search.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll("#duanTable tbody tr").forEach(row => {
            let rowText = row.innerText.toLowerCase();
            row.querySelectorAll("input").forEach(inp => {
                rowText += " " + inp.value.toLowerCase();
            });
            row.querySelectorAll("select").forEach(sel => {
                rowText += " " + sel.options[sel.selectedIndex].text.toLowerCase();
            });
            row.style.display = rowText.includes(keyword) ? "" : "none";
        });
        document.querySelectorAll(".duan-mobile-card").forEach(card => {
            card.style.display = card.innerText.toLowerCase().includes(keyword) ? "" : "none";
        });
    });
});
</script>
@endsection
