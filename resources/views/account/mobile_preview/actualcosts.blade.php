@extends('account.mobile_preview.layout')

@section('title', 'Quản lý Marketing - Mobile App')
@section('back_url', route('account.app.preview', ['tab' => 'marketing']))
@section('topbar_title', 'Quản lý Marketing')
@section('topbar_subtitle', 'Danh sách chiến dịch & chi phí')

@section('app_css')
<style>
  .task-card {
    background: #fff;
    border-radius: 16px;
    padding: 14px;
    margin-bottom: 10px;
    box-shadow: var(--app-shadow);
    border: 1px solid rgba(226, 232, 240, 0.8);
  }
  .task-badge {
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    white-space: nowrap;
  }
  .task-meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    background: #f8fafc;
    border-radius: 10px;
    padding: 9px 10px;
    margin-top: 10px;
  }
</style>
@endsection

@section('app_content')
  <form method="GET" action="{{ route('account.app.actualcosts') }}" class="mb-2">
    <div class="d-flex" style="gap: 8px;">
      <select name="report_id" class="app-select" onchange="this.form.submit()" style="padding: 8px 10px; font-size: 12.5px;">
        <option value="">Tất cả kỳ báo cáo</option>
        @foreach(($reports ?? []) as $rep)
          <option value="{{ $rep->id }}" {{ (string)($selectedReportId ?? '') === (string)$rep->id ? 'selected' : '' }}>
            {{ $rep->name ?? ('Kỳ #' . $rep->id) }}
          </option>
        @endforeach
      </select>
    </div>
  </form>

  <div class="chip-row">
    <a href="{{ route('account.app.actualcosts', ['report_id' => $selectedReportId ?? '']) }}" class="app-chip {{ !request()->has('approved') && !request()->has('outstanding') ? 'active' : '' }}">Tất cả</a>
    <a href="{{ route('account.app.actualcosts', ['report_id' => $selectedReportId ?? '', 'approved' => 1]) }}" class="app-chip {{ request('approved') === '1' ? 'active' : '' }}">Đã duyệt</a>
    <a href="{{ route('account.app.actualcosts', ['report_id' => $selectedReportId ?? '', 'approved' => 0]) }}" class="app-chip {{ request('approved') === '0' ? 'active' : '' }}">Chờ duyệt</a>
    <a href="{{ route('account.app.actualcosts', ['report_id' => $selectedReportId ?? '', 'outstanding' => 1]) }}" class="app-chip {{ request('outstanding') === '1' ? 'active' : '' }}">Còn nợ</a>
  </div>

  @forelse(($tasks ?? []) as $task)
    <div class="task-card">
      <div class="d-flex justify-content-between align-items-start" style="gap: 8px;">
        <div class="min-w-0">
          <div style="font-size: 13.5px; font-weight: 700; color: var(--app-dark);">
            {{ $task->Post->name ?? 'Chưa gắn dự án' }}
          </div>
          <div style="font-size: 11.5px; color: var(--app-muted); margin-top: 2px;">
            <i class="tio-user-outlined mr-1"></i>{{ $task->handler->yourname ?? 'N/A' }}
            @if($task->channel)
              • <span class="text-primary font-weight-bold">{{ $task->channel->name }}</span>
            @endif
          </div>
        </div>
        @if((int)$task->approved === 1)
          <span class="task-badge bg-soft-green">Đã duyệt</span>
        @else
          <span class="task-badge bg-soft-amber">Chờ duyệt</span>
        @endif
      </div>

      <div class="task-meta-grid">
        <div>
          <div style="font-size: 10.5px; color: var(--app-muted);">Dự kiến ({{ $task->days ?? 1 }} ngày)</div>
          <div style="font-size: 13px; font-weight: 700;">{{ number_format((float)($task->expected_costs * ($task->days ?? 1)), 0, ',', '.') }} đ</div>
        </div>
        <div>
          <div style="font-size: 10.5px; color: var(--app-muted);">Thực tế</div>
          <div style="font-size: 13px; font-weight: 700; color: var(--app-primary);">{{ number_format((float)$task->actual_costs, 0, ',', '.') }} đ</div>
        </div>
        @if((float)$task->extra_money > 0)
        <div>
          <div style="font-size: 10.5px; color: var(--app-muted);">Bù thêm</div>
          <div style="font-size: 12.5px; font-weight: 700; color: var(--app-danger);">+{{ number_format((float)$task->extra_money, 0, ',', '.') }} đ</div>
        </div>
        @endif
        @if((float)$task->refund_money > 0)
        <div>
          <div style="font-size: 10.5px; color: var(--app-muted);">Hoàn lại</div>
          <div style="font-size: 12.5px; font-weight: 700; color: var(--app-success);">{{ number_format((float)$task->refund_money, 0, ',', '.') }} đ</div>
        </div>
        @endif
      </div>
    </div>
  @empty
    <div class="app-card text-center py-4">
      <i class="tio-inbox text-muted" style="font-size: 32px;"></i>
      <div class="text-muted mt-2" style="font-size: 13px;">Không có chiến dịch nào trong bộ lọc này.</div>
    </div>
  @endforelse

  @if(isset($tasks) && method_exists($tasks, 'links'))
    <div class="d-flex justify-content-center mt-2">
      {{ $tasks->links('pagination::simple-bootstrap-4') }}
    </div>
  @endif
@endsection

@section('bottom_nav')
  @include('account.mobile_preview._bottom_nav', ['currentNav' => 'marketing'])
@endsection
