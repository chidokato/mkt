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
            <li class="breadcrumb-item active" aria-current="page">Phòng ban</li>
          </ol>
        </nav>
        <h1 class="page-header-title">Phòng ban</h1>
      </div>
      <div class="col-sm-auto">
        <a class="btn btn-primary" href="{{ route('departments.create') }}">
          <i class="tio-add mr-1"></i> {{ __('lang.add') }}
        </a>
      </div>
    </div>
  </div>

  <div class="d-block d-md-none mb-2">
    <a class="btn btn-primary w-100 font-weight-bold" href="{{ route('departments.create') }}" style="border-radius: 12px;">
      <i class="tio-add mr-1"></i> {{ __('lang.add') }} phòng ban
    </a>
  </div>

  <!-- Mobile Cards (< 768px) -->
  <div class="d-block d-md-none">
    @if(count($departments) > 0)
      <?php dequymenuMobile($departments, 0, 0); ?>
    @else
      <div class="card border-0 p-4 text-center text-muted" style="border-radius: 14px;">Chưa có dữ liệu phòng ban.</div>
    @endif
  </div>

  <div class="card d-none d-md-block">
    <div class="table-responsive">
      @if(count($departments) > 0)
      <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
        <thead class="thead-light">
          <tr>
            <th></th>
            <th>Tên phòng ban</th>
            <th>Mã</th>
            <th>Người tạo</th>
            <th>Ngày tạo</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php dequymenu($departments, 0, $str = ''); ?>
        </tbody>
      </table>
      @else
      <div class="p-4 text-center text-muted">Chưa có dữ liệu phòng ban.</div>
      @endif
    </div>
  </div>
</div>

<?php
function dequymenuMobile($menulist, $parent = 0, $level = 0)
{
    foreach ($menulist as $val) {
        if ($val['parent'] == $parent) {
            $marginLeft = min($level * 14, 42);
            ?>
            <div class="card border-0 mb-2" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(15,23,42,0.04); margin-left: {{ $marginLeft }}px;">
              <div class="card-body" style="padding: 9px 12px;">
                <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
                  <div class="min-w-0">
                    <div class="font-weight-bold text-dark text-truncate" style="font-size: 13px;">
                      @if($level > 0)<span class="text-primary mr-1">└</span>@endif{{ $val->name }}
                    </div>
                    <div class="text-muted" style="font-size: 11px;">
                      @if($val->code) Mã: {{ $val->code }} • @endif {{ date('d/m/Y', strtotime($val->created_at)) }}
                    </div>
                  </div>
                  <div class="d-flex align-items-center flex-shrink-0" style="gap: 4px;">
                    <a href="{{ route('departments.duplicate', $val->id) }}" class="btn btn-xs btn-white border" title="Nhân bản" style="border-radius: 8px; padding: 4px 7px;"><i class="tio-copy"></i></a>
                    <a href="{{ route('departments.edit', $val) }}" class="btn btn-xs btn-white border" title="Sửa" style="border-radius: 8px; padding: 4px 7px;"><i class="tio-edit"></i></a>
                    <form action="{{ route('departments.destroy', $val) }}" method="POST" class="d-inline mb-0">
                      @csrf
                      @method('DELETE')
                      <button type="submit" onclick="return confirm('Bạn chắc chắn?')" class="btn btn-xs btn-soft-danger" title="Xóa" style="border-radius: 8px; padding: 4px 7px;"><i class="tio-delete-outlined"></i></button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
            <?php
            dequymenuMobile($menulist, $val['id'], $level + 1);
        }
    }
}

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
                <a href="{{ route('departments.duplicate', $val->id) }}" class="btn btn-sm btn-white">Nhân bản</a>
                <a href="{{ route('departments.edit', $val) }}" class="btn btn-sm btn-white">Sửa</a>
                <form action="{{ route('departments.destroy', $val) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" onclick="return confirm('Bạn chắc chắn?')" class="btn btn-sm btn-danger">Xóa</button>
                </form>
              </td>
            </tr>
            <?php
            dequymenu($menulist, $val['id'], $str . '|-----');
        }
    }
}
?>
@endsection
