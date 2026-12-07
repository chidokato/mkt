
<?php
  $isHome = request()->routeIs('account.dashboard.main');
  $isMkt = request()->routeIs('mobile.tab.marketing') || request()->is('mkt-register*', 'actualcosts*', 'ns-debt*', 'tasks/expense*', 'report*', 'deposits*', 'withdrawals*');
  $isWallet = request()->routeIs('mobile.tab.wallet') || request()->is('wallet*');
  $isTools = request()->routeIs('mobile.tab.tools') || request()->is('opened*', 'invite*', 'admin*');
  $isAccount = request()->routeIs('mobile.tab.account', 'account.profile.edit');
?>

<div class="d-md-none">
  <nav class="mapp-bottom-nav" aria-label="Điều hướng Mobile">
    <a href="<?php echo e(route('account.dashboard.main')); ?>" class="mapp-nav-btn <?php echo e($isHome ? 'active' : ''); ?>">
      <i class="tio-home-vs-1-outlined"></i>
      <span>Tổng quan</span>
    </a>
    <a href="<?php echo e(route('mobile.tab.marketing')); ?>" class="mapp-nav-btn <?php echo e($isMkt ? 'active' : ''); ?>">
      <i class="tio-layers-outlined"></i>
      <span>Marketing</span>
    </a>
    <a href="<?php echo e(route('mobile.tab.wallet')); ?>" class="mapp-nav-btn <?php echo e($isWallet ? 'active' : ''); ?>">
      <i class="tio-wallet-outlined"></i>
      <span>Ví tiền</span>
    </a>
    <a href="<?php echo e(route('mobile.tab.tools')); ?>" class="mapp-nav-btn <?php echo e($isTools ? 'active' : ''); ?>">
      <i class="tio-apps"></i>
      <span>Tiện ích</span>
    </a>
    <a href="<?php echo e(route('mobile.tab.account')); ?>" class="mapp-nav-btn <?php echo e($isAccount ? 'active' : ''); ?>">
      <i class="tio-user-outlined"></i>
      <span>Tài khoản</span>
    </a>
  </nav>
</div>
<?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/layout/_mobile_app_nav.blade.php ENDPATH**/ ?>