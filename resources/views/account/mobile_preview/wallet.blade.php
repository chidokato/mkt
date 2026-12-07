@extends('account.mobile_preview.layout')

@section('title', 'Lịch sử ví tiền - Mobile App')
@section('back_url', route('account.app.preview', ['tab' => 'wallet']))
@section('topbar_title', 'Lịch sử ví tiền')
@section('topbar_subtitle', 'Biến động số dư tài khoản')

@section('app_content')
  <div class="app-card d-flex justify-content-between align-items-center" style="background: #0f172a; color: #fff;">
    <div>
      <div style="font-size: 11.5px; opacity: 0.75;">Số dư khả dụng</div>
      <div style="font-size: 20px; font-weight: 700;">{{ number_format((float)($wallet->balance ?? 0), 0, ',', '.') }} đ</div>
    </div>
    <a href="{{ route('account.app.deposit') }}" class="btn btn-sm btn-primary rounded-pill px-3 font-weight-bold">+ Nạp tiền</a>
  </div>

  <div class="chip-row">
    <a href="{{ route('account.app.wallet') }}" class="app-chip {{ !request('type') ? 'active' : '' }}">Tất cả</a>
    <a href="{{ route('account.app.wallet', ['type' => 'deposit']) }}" class="app-chip {{ request('type') === 'deposit' ? 'active' : '' }}">Nạp tiền</a>
    <a href="{{ route('account.app.wallet', ['type' => 'withdraw']) }}" class="app-chip {{ request('type') === 'withdraw' ? 'active' : '' }}">Rút tiền</a>
  </div>

  <div class="app-list-group">
    @forelse(($transactions ?? []) as $tx)
      @php
        $amount = (float) ($tx->amount ?? 0);
        $isCredit = in_array($tx->type ?? '', ['deposit', 'refund', 'transfer_in', 'credit'], true) || $amount > 0 && !in_array($tx->type ?? '', ['withdraw', 'debit', 'payment', 'transfer_out'], true);
      @endphp
      <div class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon {{ $isCredit ? 'bg-soft-green' : 'bg-soft-rose' }}">
            <i class="{{ $isCredit ? 'tio-arrow-downward' : 'tio-arrow-upward' }}"></i>
          </div>
          <div class="min-w-0">
            <p class="app-list-title text-truncate">{{ $tx->description ?: ucfirst($tx->type ?? 'Giao dịch') }}</p>
            <p class="app-list-desc">{{ optional($tx->created_at)->format('d/m/Y H:i') }}</p>
          </div>
        </div>
        <div class="text-right flex-shrink-0">
          <div style="font-size: 13.5px; font-weight: 700; color: {{ $isCredit ? '#059669' : '#e11d48' }};">
            {{ $isCredit ? '+' : '-' }}{{ number_format(abs($amount), 0, ',', '.') }} đ
          </div>
          @if(isset($tx->balance_after))
            <div style="font-size: 10.5px; color: var(--app-muted);">SD: {{ number_format((float)$tx->balance_after, 0, ',', '.') }}</div>
          @endif
        </div>
      </div>
    @empty
      <div class="p-4 text-center text-muted" style="font-size: 13px;">Chưa có giao dịch nào.</div>
    @endforelse
  </div>
@endsection

@section('bottom_nav')
  @include('account.mobile_preview._bottom_nav', ['currentNav' => 'wallet'])
@endsection
