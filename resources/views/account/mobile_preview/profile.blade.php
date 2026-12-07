@extends('account.mobile_preview.layout')

@section('title', 'Hồ sơ cá nhân - Mobile App')
@section('back_url', route('account.app.preview', ['tab' => 'account']))
@section('topbar_title', 'Hồ sơ cá nhân')
@section('topbar_subtitle', 'Thông tin & Bảo mật')

@section('app_content')
  <div class="app-card text-center">
    <img src="{{ $user->avatar }}" alt="" style="width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 3px solid #e2e8f0;">
    <div style="font-size: 17px; font-weight: 700; margin-top: 8px;">{{ $user->yourname }}</div>
    <div style="font-size: 12.5px; color: var(--app-muted);">{{ $user->email }}</div>
    @if($user->employee_code)
      <span class="badge badge-soft-primary mt-2">Mã nhân viên: {{ $user->employee_code }}</span>
    @endif
  </div>

  <div class="app-list-group">
    <div class="app-list-item">
      <span style="font-size: 12.5px; color: var(--app-muted);">Số điện thoại</span>
      <span style="font-size: 13px; font-weight: 600;">{{ $user->phone ?: 'Chưa cập nhật' }}</span>
    </div>
    <div class="app-list-item">
      <span style="font-size: 12.5px; color: var(--app-muted);">Email phụ</span>
      <span style="font-size: 13px; font-weight: 600;">{{ $user->secondary_email ?: 'Chưa có' }}</span>
    </div>
    <div class="app-list-item">
      <span style="font-size: 12.5px; color: var(--app-muted);">Phòng ban</span>
      <span style="font-size: 13px; font-weight: 600;">{{ $user->Department->name ?? 'Chưa phân bổ' }}</span>
    </div>
    <div class="app-list-item">
      <span style="font-size: 12.5px; color: var(--app-muted);">KPI hiện tại</span>
      <span style="font-size: 13px; font-weight: 700; color: var(--app-primary);">{{ $user->kpi ?: '0%' }}</span>
    </div>
  </div>

  <a href="{{ route('account.profile.edit') }}" class="app-btn-primary">
    <i class="tio-edit"></i> Chỉnh sửa hồ sơ & Đổi mật khẩu
  </a>
@endsection

@section('bottom_nav')
  @include('account.mobile_preview._bottom_nav', ['currentNav' => 'account'])
@endsection
