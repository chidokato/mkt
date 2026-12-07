<div id="sidebarMain" class="d-none d-md-block">
  <aside class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-bordered default navbar-vertical-aside-initialized ">
  <div class="navbar-vertical-container">
    <div class="navbar-vertical-footer-offset">
      <div class="navbar-brand-wrapper justify-content-between">
        <!-- Logo -->
          <a class="navbar-brand" href="<?php echo e(asset('')); ?>" aria-label="Front">
            <img class="navbar-brand-logo" src="account/img/logo/logo.svg" alt="Logo">
            <img class="navbar-brand-logo-mini" src="account/img/logo/logomini.svg" alt="Logo">
          </a>
        
        <!-- End Logo -->

        <!-- Navbar Vertical Toggle -->
        <button type="button" class="js-navbar-vertical-aside-toggle-invoker navbar-vertical-aside-toggle btn btn-icon btn-xs btn-ghost-dark">
          <i class="tio-clear tio-lg"></i>
        </button>
        <!-- End Navbar Vertical Toggle -->
      </div>

      <!-- Content -->
      <div class="navbar-vertical-content">
        <ul class="navbar-nav navbar-nav-lg nav-tabs">
          <?php if(!request()->is('admin*')): ?>
          <!-- Dashboards -->
          <li class="navbar-vertical-aside-has-menu show">
            <a class="js-navbar-vertical-aside-menu-link nav-link active" href="./" title="Trang chủ">
              <i class="tio-home-vs-1-outlined nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Trang chủ</span>
            </a>
          </li>
          <!-- End Dashboards -->

          <li class="nav-item">
            <small class="nav-subtitle" title="Marketing">Marketing</small>
            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
          </li>

          <!-- Pages -->
          
          <li class="nav-item ">
            <a class="js-nav-tooltip-link nav-link " href="mkt-register" title="Đăng ký Marketing" data-placement="left">
              <i class="tio-add-circle nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Đăng ký Marketing</span>
            </a>
          </li>

          <li class="nav-item ">
            <a class="js-nav-tooltip-link nav-link " href="actualcosts" title="Quản lý Marketing" data-placement="left">
               <i class="tio-layers-outlined nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Quản lý Marketing</span>
            </a>
          </li>

          <li class="nav-item ">
            <a class="js-nav-tooltip-link nav-link " href="ns-debt" title="Danh sách nợ tiền" data-placement="left">
               <i class="tio-user-outlined nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Danh sách nợ tiền</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('wallet.index') ? 'active' : ''); ?>" href="wallet" title="Ví tiền" data-placement="left">
              <i class="tio-wallet nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Ví tiền</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('wallet.deposit.*') ? 'active' : ''); ?>" href="wallet/deposit" title="Nạp tiền" data-placement="left">
              <i class="tio-credit-card-add nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Nạp tiền</span>
            </a>
          </li>
          <?php if(auth()->check() && in_array((int)auth()->user()->rank, [1], true)): ?>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('wallet.bulk.*') ? 'active' : ''); ?>" href="wallet/transfer" title="Chuyển tiền" data-placement="left">
              <i class="tio-send nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Chuyển tiền</span>
            </a>
          </li>
          <?php endif; ?>

          
          <?php if(auth()->check() && in_array((int)auth()->user()->rank, [1], true)): ?>
          <li class="nav-item">
            <small class="nav-subtitle" title="Quản lý">Quản lý</small>
            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
          </li>
          <li class="nav-item ">
            <a class="js-nav-tooltip-link nav-link " href="report" title="Duyệt Marketing" data-placement="left">
              <i class="tio-checkmark-circle nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Duyệt Marketing</span>
            </a>
          </li>
          <li class="nav-item ">
            <a class="js-nav-tooltip-link nav-link " href="deposits" title="Duyệt đóng tiền" data-placement="left">
              <i class="tio-credit-card-outlined nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Duyệt đóng tiền</span>
            </a>
          </li>
          <li class="nav-item ">
            <a class="js-nav-tooltip-link nav-link " href="withdrawals" title="Duyệt rút tiền" data-placement="left">
              <i class="tio-money-vs nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Duyệt rút tiền</span>
            </a>
          </li>
          <?php endif; ?>
          <?php endif; ?>

          <?php if(auth()->check() && ((int)auth()->user()->rank === 1 || (int)auth()->user()->permission <= 2)): ?>
          <?php
            $isAdminArea = request()->is('admin*');
            $isConfigActive = $isAdminArea || request()->routeIs(
              'account.users.*',
              'admin.bulk_mail.*',
              'account.wallets',
              'wallets.*',
              'task_cost_period.*',
              'departments.*',
              'suppliers.*',
              'channels.*',
              'duan.*',
              'admin.impersonate.*'
            );
          ?>
          <?php if($isAdminArea): ?>
          <li class="nav-item">
            <small class="nav-subtitle" title="Cấu hình">Cấu hình</small>
            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('account.users.*') ? 'active' : ''); ?>" href="<?php echo e(route('account.users.index')); ?>" title="Người dùng" data-placement="left">
              <i class="tio-user-outlined nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Người dùng</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('admin.bulk_mail.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.bulk_mail.create')); ?>" title="Gửi mail" data-placement="left">
              <i class="tio-email-outlined nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Gửi mail</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('account.wallets', 'wallets.*') ? 'active' : ''); ?>" href="<?php echo e(route('account.wallets')); ?>" title="Quản lý ví tiền" data-placement="left">
              <i class="tio-wallet nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Quản lý ví tiền</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('task_cost_period.*') ? 'active' : ''); ?>" href="<?php echo e(route('task_cost_period.index')); ?>" title="Thống kê" data-placement="left">
              <i class="tio-chart-bar-1 nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Thống kê</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('duan.*') ? 'active' : ''); ?>" href="<?php echo e(route('duan.index')); ?>" title="Quản lý dự án" data-placement="left">
              <i class="tio-layers-outlined nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Quản lý dự án</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('departments.*') ? 'active' : ''); ?>" href="<?php echo e(route('departments.index')); ?>" title="Phòng ban" data-placement="left">
              <i class="tio-group-senior nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Phòng ban</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('suppliers.*') ? 'active' : ''); ?>" href="<?php echo e(route('suppliers.index')); ?>" title="Nhà cung cấp" data-placement="left">
              <i class="tio-shop nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Nhà cung cấp</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('channels.*') ? 'active' : ''); ?>" href="<?php echo e(route('channels.index')); ?>" title="Kênh chạy" data-placement="left">
              <i class="tio-share nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Kênh chạy</span>
            </a>
          </li>
          <?php if((int) (auth()->user()->permission ?? 6) <= 1): ?>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('admin.impersonate.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.impersonate.index')); ?>" title="Đăng nhập danh nghĩa" data-placement="left">
              <i class="tio-sign-in nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Đăng nhập danh nghĩa</span>
            </a>
          </li>
          <?php endif; ?>
          <li class="nav-item">
            <a class="js-nav-tooltip-link nav-link <?php echo e(request()->routeIs('account.app.preview') ? 'active' : ''); ?>" href="<?php echo e(route('account.app.preview')); ?>" title="Giao diện Mobile App" data-placement="left">
              <i class="tio-devices nav-icon"></i>
              <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">Giao diện Mobile App</span>
            </a>
          </li>
          <?php endif; ?>
          <?php endif; ?>
        </ul>
      </div>
      <!-- End Content -->
    </div>
  </div>
</aside></div>
<?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/layout/menu.blade.php ENDPATH**/ ?>