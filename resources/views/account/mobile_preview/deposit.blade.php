@extends('account.mobile_preview.layout')

@section('title', 'Nạp tiền vào ví - Mobile App')
@section('back_url', route('account.app.preview', ['tab' => 'wallet']))
@section('topbar_title', 'Nạp tiền vào ví')
@section('topbar_subtitle', 'Chuyển khoản nhanh qua QR')

@section('app_css')
<style>
  .amount-presets {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-bottom: 14px;
  }
  .preset-btn {
    border: 1px solid var(--app-border);
    background: #fff;
    border-radius: 12px;
    padding: 10px 6px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--app-dark);
    cursor: pointer;
  }
  .preset-btn.active {
    background: var(--app-primary-soft);
    border-color: var(--app-primary);
    color: var(--app-primary);
  }
</style>
@endsection

@section('app_content')
  <form method="POST" action="{{ route('wallet.deposit.create') }}" class="app-card">
    @csrf
    <div class="app-form-group">
      <label class="app-label">Số tiền muốn nạp (VNĐ)</label>
      <input type="number" id="depositAmount" name="amount" class="app-input" value="1000000" min="10000" step="10000" required style="font-size: 18px; font-weight: 700; color: var(--app-primary);">
    </div>

    <div class="amount-presets">
      <button type="button" class="preset-btn" onclick="setDepositAmount(500000, this)">500.000đ</button>
      <button type="button" class="preset-btn active" onclick="setDepositAmount(1000000, this)">1.000.000đ</button>
      <button type="button" class="preset-btn" onclick="setDepositAmount(2000000, this)">2.000.000đ</button>
      <button type="button" class="preset-btn" onclick="setDepositAmount(5000000, this)">5.000.000đ</button>
      <button type="button" class="preset-btn" onclick="setDepositAmount(10000000, this)">10.000.000đ</button>
      <button type="button" class="preset-btn" onclick="setDepositAmount(20000000, this)">20.000.000đ</button>
    </div>

    <div class="app-card" style="background: #f8fafc; padding: 12px; font-size: 12px; color: var(--app-muted);">
      <i class="tio-info-outined text-primary mr-1"></i>
      Sau khi bấm <strong>Tạo lệnh nạp tiền</strong>, hệ thống sẽ sinh mã QR chuyển khoản tự động kèm nội dung giao dịch.
    </div>

    <button type="submit" class="app-btn-primary">
      <i class="tio-qr-code"></i> Tạo lệnh nạp tiền & Mã QR
    </button>
  </form>
@endsection

@section('bottom_nav')
  @include('account.mobile_preview._bottom_nav', ['currentNav' => 'wallet'])
@endsection

@section('app_js')
<script>
  function setDepositAmount(val, btn) {
    document.getElementById('depositAmount').value = val;
    document.querySelectorAll('.preset-btn').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
  }
</script>
@endsection
