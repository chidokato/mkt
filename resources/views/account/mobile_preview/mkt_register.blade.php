@extends('account.mobile_preview.layout')

@section('title', 'Đăng ký Marketing - Mobile App')
@section('back_url', route('account.app.preview', ['tab' => 'marketing']))
@section('topbar_title', 'Đăng ký Marketing')
@section('topbar_subtitle', 'Tạo chiến dịch mới')

@section('app_content')
  @if(!$canRegister && $blockReason)
    <div class="app-card" style="background: #fffbeb; border-color: #fde68a;">
      <div class="d-flex align-items-start" style="gap: 10px;">
        <i class="tio-warning text-warning" style="font-size: 20px; margin-top: 2px;"></i>
        <div>
          <div style="font-size: 13px; font-weight: 700; color: #92400e;">Lưu ý điều kiện đăng ký</div>
          <div style="font-size: 12px; color: #b45309; margin-top: 2px;">{{ $blockReason }}</div>
        </div>
      </div>
    </div>
  @endif

  <form method="POST" action="{{ route('account.tasksstore') }}" class="app-card">
    @csrf
    <div class="app-form-group">
      <label class="app-label">Dự án chạy quảng cáo <span class="text-danger">*</span></label>
      <select name="post_id" class="app-select" required>
        <option value="">-- Chọn dự án --</option>
        @foreach(($posts ?? []) as $post)
          <option value="{{ $post->id }}">{{ $post->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="app-form-group">
      <label class="app-label">Kênh quảng cáo <span class="text-danger">*</span></label>
      <select name="channel_id" class="app-select" required>
        <option value="">-- Chọn kênh --</option>
        @foreach(($channels ?? []) as $channel)
          <option value="{{ $channel->id }}">{{ $channel->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="row" style="margin-left: -6px; margin-right: -6px;">
      <div class="col-6" style="padding-left: 6px; padding-right: 6px;">
        <div class="app-form-group">
          <label class="app-label">Ngân sách/ngày (đ)</label>
          <input type="number" id="mktDailyCost" name="expected_costs" class="app-input" placeholder="500000" min="0" step="50000" value="500000" oninput="calcTotalMkt()">
        </div>
      </div>
      <div class="col-6" style="padding-left: 6px; padding-right: 6px;">
        <div class="app-form-group">
          <label class="app-label">Số ngày chạy</label>
          <input type="number" id="mktDays" name="days" class="app-input" min="1" max="31" value="7" oninput="calcTotalMkt()">
        </div>
      </div>
    </div>

    <div class="app-card" style="background: #eff6ff; border-color: #bfdbfe; padding: 12px;">
      <div class="d-flex justify-content-between align-items-center">
        <span style="font-size: 12px; color: #1e40af; font-weight: 600;">Tổng dự kiến</span>
        <span id="mktTotalDisplay" style="font-size: 16px; font-weight: 700; color: #1d4ed8;">3.500.000 đ</span>
      </div>
    </div>

    <div class="app-form-group">
      <label class="app-label">Ghi chú chiến dịch</label>
      <textarea name="note" rows="3" class="app-textarea" placeholder="Nhập target, khu vực, yêu cầu nội dung..."></textarea>
    </div>

    <button type="submit" class="app-btn-primary" {{ !$canRegister ? 'disabled style=opacity:0.6' : '' }}>
      <i class="tio-checkmark-circle"></i> Gửi đăng ký Marketing
    </button>
  </form>
@endsection

@section('bottom_nav')
  @include('account.mobile_preview._bottom_nav', ['currentNav' => 'marketing'])
@endsection

@section('app_js')
<script>
  function calcTotalMkt() {
    var daily = parseFloat(document.getElementById('mktDailyCost').value || 0);
    var days = parseInt(document.getElementById('mktDays').value || 0);
    var total = daily * days;
    document.getElementById('mktTotalDisplay').textContent = Number(total).toLocaleString('vi-VN') + ' đ';
  }
</script>
@endsection
