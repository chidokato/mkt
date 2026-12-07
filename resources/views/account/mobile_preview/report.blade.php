@extends('account.mobile_preview.layout')

@section('title', 'Duyệt Marketing - Mobile App')
@section('back_url', route('account.app.preview', ['tab' => 'marketing']))
@section('topbar_title', 'Duyệt Marketing')
@section('topbar_subtitle', 'Danh sách các kỳ báo cáo')

@section('app_content')
  @forelse(($reports ?? []) as $rep)
    <div class="app-card">
      <div class="d-flex justify-content-between align-items-start" style="gap: 8px;">
        <div>
          <div style="font-size: 14px; font-weight: 700;">{{ $rep->name ?? ('Kỳ báo cáo #' . $rep->id) }}</div>
          <div style="font-size: 12px; color: var(--app-muted); margin-top: 2px;">
            {{ $rep->tasks_count ?? 0 }} chiến dịch đăng ký
          </div>
        </div>
        @if((int)($rep->active ?? 0) === 1)
          <span class="badge badge-soft-success rounded-pill px-2 py-1">Đang mở</span>
        @else
          <span class="badge badge-soft-secondary rounded-pill px-2 py-1">Đã đóng</span>
        @endif
      </div>
      <div class="d-flex justify-content-end mt-3 pt-2" style="border-top: 1px solid #f1f5f9; gap: 8px;">
        <a href="{{ route('account.app.actualcosts', ['report_id' => $rep->id]) }}" class="btn btn-xs btn-soft-primary rounded-pill px-3">
          Xem danh sách MKT
        </a>
        <a href="report/{{ $rep->id }}" class="btn btn-xs btn-primary rounded-pill px-3">
          Duyệt trên Web
        </a>
      </div>
    </div>
  @empty
    <div class="app-card text-center py-4 text-muted" style="font-size: 13px;">Chưa có kỳ báo cáo nào.</div>
  @endforelse
@endsection

@section('bottom_nav')
  @include('account.mobile_preview._bottom_nav', ['currentNav' => 'marketing'])
@endsection
