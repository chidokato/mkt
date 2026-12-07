@extends('account.mobile_preview.layout')

@section('title', 'Danh sách nợ tiền - Mobile App')
@section('back_url', route('account.app.preview', ['tab' => 'marketing']))
@section('topbar_title', 'Danh sách nợ tiền')
@section('topbar_subtitle', 'Các khoản bù thêm chưa tất toán')

@section('app_content')
  @php
    $debtList = $tasks ?? collect();
    $totalDebt = $debtList->sum('extra_money');
  @endphp

  <div class="app-card" style="background: linear-gradient(135deg, #e11d48, #be123c); color: #fff;">
    <div style="font-size: 11.5px; opacity: 0.9;">Tổng nợ hiển thị trên trang</div>
    <div style="font-size: 24px; font-weight: 700; margin-top: 2px;">{{ number_format((float)$totalDebt, 0, ',', '.') }} đ</div>
  </div>

  @forelse($debtList as $task)
    <div class="app-card">
      <div class="d-flex justify-content-between align-items-start" style="gap: 8px;">
        <div class="min-w-0">
          <div style="font-size: 13.5px; font-weight: 700;">{{ $task->handler->yourname ?? 'Nhân sự' }}</div>
          <div style="font-size: 12px; color: var(--app-muted); margin-top: 2px;">
            {{ $task->Post->name ?? 'Dự án' }} • {{ $task->Report->name ?? ('Kỳ #' . $task->report_id) }}
          </div>
        </div>
        <span style="font-size: 14px; font-weight: 700; color: #e11d48; white-space: nowrap;">
          {{ number_format((float)$task->extra_money, 0, ',', '.') }} đ
        </span>
      </div>
      <div class="d-flex justify-content-between align-items-center mt-2 pt-2" style="border-top: 1px solid #f1f5f9; font-size: 11.5px; color: var(--app-muted);">
        <span>Kênh: {{ $task->channel->name ?? 'N/A' }}</span>
        <span class="badge badge-soft-danger">Chưa tất toán</span>
      </div>
    </div>
  @empty
    <div class="app-card text-center py-4">
      <i class="tio-checkmark-circle text-success" style="font-size: 34px;"></i>
      <div class="font-weight-bold mt-2" style="font-size: 14px;">Tuyệt vời! Không có khoản nợ nào.</div>
    </div>
  @endforelse
@endsection

@section('bottom_nav')
  @include('account.mobile_preview._bottom_nav', ['currentNav' => 'marketing'])
@endsection
