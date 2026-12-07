@php $currentNav = $currentNav ?? 'home'; @endphp
<a href="{{ route('account.app.preview', ['tab' => 'home']) }}" class="nav-tab-btn {{ $currentNav === 'home' ? 'active' : '' }}">
  <i class="tio-home-vs-1-outlined"></i>
  <span>Tổng quan</span>
</a>
<a href="{{ route('account.app.preview', ['tab' => 'marketing']) }}" class="nav-tab-btn {{ $currentNav === 'marketing' ? 'active' : '' }}">
  <i class="tio-layers-outlined"></i>
  <span>Marketing</span>
</a>
<a href="{{ route('account.app.preview', ['tab' => 'wallet']) }}" class="nav-tab-btn {{ $currentNav === 'wallet' ? 'active' : '' }}">
  <i class="tio-wallet-outlined"></i>
  <span>Ví tiền</span>
</a>
<a href="{{ route('account.app.preview', ['tab' => 'tools']) }}" class="nav-tab-btn {{ $currentNav === 'tools' ? 'active' : '' }}">
  <i class="tio-apps"></i>
  <span>Tiện ích</span>
</a>
<a href="{{ route('account.app.preview', ['tab' => 'account']) }}" class="nav-tab-btn {{ $currentNav === 'account' ? 'active' : '' }}">
  <i class="tio-user-outlined"></i>
  <span>Tài khoản</span>
</a>
