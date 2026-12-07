<header id="header" class="navbar navbar-expand-lg navbar-fixed navbar-height navbar-flush navbar-container navbar-bordered">
  <div class="navbar-nav-wrap">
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
</header><?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/layout/header.blade.php ENDPATH**/ ?>