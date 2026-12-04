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
            <li class="breadcrumb-item active" aria-current="page">Kênh chạy</li>
          </ol>
        </nav>
        <h1 class="page-header-title">Kênh chạy</h1>
      </div>
      <div class="col-sm-auto">
        <a class="btn btn-primary" href="{{ route('channels.create') }}">
          <i class="tio-add mr-1"></i> {{ __('lang.add') }}
        </a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="table-responsive">
      @if(count($channels) > 0)
      <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
        <thead class="thead-light">
          <tr>
            <th></th>
            <th>Tên kênh</th>
            <th>Mã</th>
            <th>Người tạo</th>
            <th>Ngày tạo</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php dequymenu($channels, 0, $str = ''); ?>
        </tbody>
      </table>
      @else
      <div class="p-4 text-center text-muted">Chưa có dữ liệu kênh chạy.</div>
      @endif
    </div>
  </div>
</div>

<?php
function dequymenu($menulist, $parent = 0, $str = '')
{
    foreach ($menulist as $val) {
        if ($val['parent'] == $parent) {
            ?>
            <tr>
              <td>{!! isset($val->img) ? '<img data-action="zoom" src="data/menu/'.$val->img.'" class="avatar avatar-xs" alt="">' : '' !!}</td>
              <td>{{ $str }}{{ $val->name }}</td>
              <td>{{ $val->code }}</td>
              <td>{{ $val->user?->name }}</td>
              <td>{{ date('d/m/Y', strtotime($val->created_at)) }}</td>
              <td class="text-right">
                <a href="{{ route('channels.duplicate', $val->id) }}" class="btn btn-sm btn-white">Nhân bản</a>
                <a href="{{ route('channels.edit', $val) }}" class="btn btn-sm btn-white">Sửa</a>
                <button type="button" class="del btn btn-sm btn-danger" data-id="{{ $val->id }}">Xóa</button>
              </td>
            </tr>
            <?php
            dequymenu($menulist, $val['id'], $str . '|-----');
        }
    }
}
?>
@endsection

@section('js')
<script>
$(document).ready(function () {
    $(document).on('click', '.del', function () {
        var id = $(this).data('id');
        if (!confirm('Bạn chắc chắn muốn xóa?')) return;
        var row = $(this).closest('tr');
        $.ajax({
            url: '{{ url("admin/channels") }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            },
            success: function () {
                row.remove();
            },
            error: function () {
                alert('Không thể xóa kênh này!');
            }
        });
    });
});
</script>
@endsection
