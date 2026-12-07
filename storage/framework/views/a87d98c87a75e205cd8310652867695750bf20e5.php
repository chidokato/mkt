<?php
  $mobilePageTitle = 'Tổng quan';
  if (request()->routeIs('mobile.tab.marketing')) $mobilePageTitle = 'Marketing';
  elseif (request()->routeIs('mobile.tab.wallet')) $mobilePageTitle = 'Ví tiền';
  elseif (request()->routeIs('mobile.tab.tools')) $mobilePageTitle = 'Tiện ích';
  elseif (request()->routeIs('mobile.tab.account')) $mobilePageTitle = 'Tài khoản';
  elseif (request()->is('mkt-register*')) $mobilePageTitle = 'Đăng ký Marketing';
  elseif (request()->is('actualcosts*')) $mobilePageTitle = 'Quản lý Marketing';
  elseif (request()->is('ns-debt*')) $mobilePageTitle = 'Danh sách nợ tiền';
  elseif (request()->is('tasks/expense*')) $mobilePageTitle = 'Báo cáo chi phí';
  elseif (request()->is('report*')) $mobilePageTitle = 'Duyệt Marketing';
  elseif (request()->is('deposits*')) $mobilePageTitle = 'Duyệt đóng tiền';
  elseif (request()->is('withdrawals*')) $mobilePageTitle = 'Duyệt rút tiền';
  elseif (request()->is('wallet/deposit*')) $mobilePageTitle = 'Nạp tiền vào ví';
  elseif (request()->is('wallet/withdraw*')) $mobilePageTitle = 'Rút tiền';
  elseif (request()->is('wallet/transfer*')) $mobilePageTitle = 'Chuyển tiền';
  elseif (request()->is('wallet*')) $mobilePageTitle = 'Lịch sử ví tiền';
  elseif (request()->is('edit*')) $mobilePageTitle = 'Thông tin cá nhân';
  elseif (request()->is('opened*')) $mobilePageTitle = 'Hướng dẫn';
  elseif (request()->is('invite*')) $mobilePageTitle = 'Thư mời';
  elseif (request()->is('admin*')) $mobilePageTitle = 'Quản trị';

  $isMainMobileTab = request()->routeIs('account.dashboard.main', 'mobile.tab.marketing', 'mobile.tab.wallet', 'mobile.tab.tools', 'mobile.tab.account');

  $fallbackBackUrl = route('account.dashboard.main');
  if (request()->is('mkt-register*', 'actualcosts*', 'ns-debt*', 'tasks/expense*', 'report*', 'deposits*', 'withdrawals*')) {
    $fallbackBackUrl = route('mobile.tab.marketing');
  } elseif (request()->is('wallet*')) {
    $fallbackBackUrl = route('mobile.tab.wallet');
  } elseif (request()->is('opened*', 'invite*', 'admin*')) {
    $fallbackBackUrl = route('mobile.tab.tools');
  } elseif (request()->is('edit*')) {
    $fallbackBackUrl = route('mobile.tab.account');
  }
?>

<header id="header" class="navbar navbar-expand-lg navbar-fixed navbar-height navbar-flush navbar-container navbar-bordered">
  <!-- Mobile App Top Bar (< 768px) -->
  <div class="mapp-topbar d-flex d-md-none w-100">
    <div class="mapp-topbar-left">
      <?php if(!$isMainMobileTab): ?>
        <a href="<?php echo e($fallbackBackUrl); ?>" id="mappBackBtn" data-fallback="<?php echo e($fallbackBackUrl); ?>" class="mapp-back-btn" aria-label="Quay lại">
          <i class="tio-chevron-left"></i>
        </a>
      <?php else: ?>
        <a href="<?php echo e(route('account.dashboard.main')); ?>" class="mapp-logo-badge">
          <img src="account/img/logo/logomini.svg" alt="Indochine">
        </a>
      <?php endif; ?>
      <div class="min-w-0">
        <div class="mapp-topbar-title"><?php echo e($mobilePageTitle); ?></div>
        <div class="mapp-topbar-subtitle"><?php echo e(request()->is('actualcosts*') ? 'Danh sách chiến dịch & chi phí' : 'Indochine Marketing'); ?></div>
      </div>
    </div>
    <div class="mapp-topbar-right">
      <a href="<?php echo e(route('mobile.tab.wallet')); ?>" class="mapp-balance-pill">
        <i class="tio-wallet-outlined"></i>
        <span><?php echo e(number_format(Auth::user()->wallet?->balance ?? 0, 0, ',', '.')); ?>đ</span>
      </a>
      <a href="<?php echo e(route('mobile.tab.account')); ?>" class="mapp-avatar-btn" title="Tài khoản">
        <img src="<?php echo e(Auth::user()->avatar); ?>" alt="<?php echo e(Auth::user()->yourname); ?>">
      </a>
    </div>
  </div>

  <!-- Desktop Header (>= 768px) -->
  <div class="navbar-nav-wrap d-none d-md-flex">
    <div class="navbar-brand-wrapper">
      <!-- Logo -->
      <a class="navbar-brand" href="<?php echo e(asset('')); ?>" aria-label="Front">
        <img class="navbar-brand-logo" src="account/img/logo/logo.svg" alt="Logo">
            <img class="navbar-brand-logo-mini" src="account/img/logo/logomini.svg" alt="Logo">
      </a>
      <!-- End Logo -->
    </div>

    <div class="navbar-nav-wrap-content-left">
      <!-- Navbar Vertical Toggle -->
      <button type="button" class="js-navbar-vertical-aside-toggle-invoker close mr-2 mr-sm-3">
        <i class="tio-first-page navbar-vertical-aside-toggle-short-align" data-toggle="tooltip" data-placement="right" title="Collapse"></i>
        <i class="tio-last-page navbar-vertical-aside-toggle-full-align" data-template='<div class="tooltip d-none d-sm-block" role="tooltip"><div class="arrow"></div><div class="tooltip-inner"></div></div>' data-toggle="tooltip" data-placement="right" title="Expand"></i>
      </button>
      <!-- End Navbar Vertical Toggle -->
    </div>

    <!-- Secondary Content -->
    <div class="navbar-nav-wrap-content-right">
      <!-- Navbar -->
      <ul class="navbar-nav align-items-center flex-row">
        <li class="mr-2 mr-sm-3">
        <div class="view-balance">
          <span id="menuBalance"><?php echo e(number_format(Auth::user()->wallet?->balance ?? 0, 0, ',', '.')); ?></span>đ
          <!-- <span id="menuHeld"><?php echo e(number_format(Auth::user()->wallet?->held_balance ?? 0, 0, ',', '.')); ?></span> đ -->

        </div>
      </li>

        <?php if(auth()->check() && (int) (auth()->user()->permission ?? 6) <= 2): ?>
        <li class="nav-item mr-2">
          <a class="btn btn-icon rounded-circle d-inline-flex align-items-center justify-content-center admin-shortcut-btn"
             href="<?php echo e(route('account.users.index')); ?>"
             data-toggle="tooltip"
             data-placement="bottom"
             title="Trang quản trị (Admin)"
             style="width: 36px; height: 36px; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #ffffff; border: 1px solid #1d4ed8; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.35);">
            <i class="fas fa-user-shield" style="font-size: 15px;"></i>
          </a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <!-- Account -->
          <div class="hs-unfold">
            <a class="js-hs-unfold-invoker navbar-dropdown-account-wrapper" href="javascript:;" data-hs-unfold-options='{
                 "target": "#accountNavbarDropdown",
                 "type": "css-animation"
               }'>
              <div class="avatar avatar-sm avatar-circle">
                <img class="avatar-img" src="<?php echo e(Auth::user()->avatar); ?>" alt="Image Description">
                <span class="avatar-status avatar-sm-status avatar-status-success"></span>
              </div>
            </a>

            <div id="accountNavbarDropdown" class="hs-unfold-content dropdown-unfold dropdown-menu dropdown-menu-right navbar-dropdown-menu navbar-dropdown-account" style="width: 16rem;">
              <div class="dropdown-item-text">
                <div class="media align-items-center">
                  <div class="avatar avatar-sm avatar-circle mr-2">
                    <img class="avatar-img" src="<?php echo e(Auth::user()->avatar); ?>" alt="Image Description">
                  </div>
                  <div class="media-body">
                    <span class="card-title h5"><?php echo e(Auth::user()->yourname); ?></span>
                    <span class="card-text"><?php echo e(Auth::user()->email); ?></span>
                  </div>
                </div>
              </div>

              <div class="dropdown-divider"></div>

              <a class="dropdown-item" href="<?php echo e(route('account.profile.edit')); ?>">
                <span class="text-truncate pr-2" title="Profile &amp; account">Profile &amp; account</span>
              </a>

              <a class="dropdown-item" href="<?php echo e(route('account.profile.edit')); ?>">
                <span class="text-truncate pr-2" title="Settings">Settings</span>
              </a>

              <div class="dropdown-divider"></div>

              <a class="dropdown-item" href="<?php echo e(route('logout')); ?>">
                <span class="text-truncate pr-2" title="Sign out">Sign out</span>
              </a>
            </div>
          </div>
          <!-- End Account -->
        </li>
      </ul>
      <!-- End Navbar -->
    </div>
    <!-- End Secondary Content -->
  </div>
</header>

<script>
  (function () {
    try {
      var currHref = window.location.href;
      var currPath = window.location.pathname;
      var lastPath = sessionStorage.getItem('mapp_curr_path');
      var lastHref = sessionStorage.getItem('mapp_curr_href');

      if (lastPath && lastPath !== currPath && lastHref) {
        sessionStorage.setItem('mapp_prev_diff_href', lastHref);
        sessionStorage.setItem('mapp_prev_diff_path', lastPath);
      }

      sessionStorage.setItem('mapp_curr_path', currPath);
      sessionStorage.setItem('mapp_curr_href', currHref);

      var backBtn = document.getElementById('mappBackBtn');
      if (backBtn) {
        backBtn.addEventListener('click', function (e) {
          var prevDiffHref = sessionStorage.getItem('mapp_prev_diff_href');
          var prevDiffPath = sessionStorage.getItem('mapp_prev_diff_path');
          if (prevDiffHref && prevDiffPath && prevDiffPath !== currPath) {
            e.preventDefault();
            window.location.href = prevDiffHref;
          }
        });
      }
    } catch (err) {}
  })();
</script><?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/layout/header.blade.php ENDPATH**/ ?>