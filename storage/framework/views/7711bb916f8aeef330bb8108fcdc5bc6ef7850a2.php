<?php $__env->startSection('content'); ?>
<div class="content container-fluid">
  <div class="page-header">
    <div class="row align-items-center">
      <div class="col-sm mb-2 mb-sm-0">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-no-gutter">
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="<?php echo e(route('account.dashboard.main')); ?>">Account</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo e($pageTitle); ?></li>
          </ol>
        </nav>
        <h1 class="page-header-title"><?php echo e($pageTitle); ?></h1>
        <p class="text-muted mb-0">Chọn người dùng bất kỳ để đăng nhập và thao tác (đăng ký, nạp tiền, rút tiền...) với danh nghĩa người dùng đó.</p>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <form method="GET" action="<?php echo e(route('admin.impersonate.index')); ?>">
        <div class="row align-items-end">
          <div class="col-12 col-md-4 mb-2">
            <input type="text" name="key" value="<?php echo e(request('key')); ?>" class="form-control" placeholder="Mã NV / tên / email / email phụ / SĐT">
          </div>
          <div class="col-12 col-md-3 mb-2">
            <select class="form-control" name="department_id">
              <option value="">Tất cả phòng ban</option>
              <?php echo $departmentOptions; ?>

            </select>
          </div>
          <div class="col-6 col-md-2 mb-2">
            <select class="form-control" name="permission">
              <option value="">Tất cả loại TK</option>
              <option value="1" <?php echo e(request('permission') === '1' ? 'selected' : ''); ?>>SuperAdmin</option>
              <option value="2" <?php echo e(request('permission') === '2' ? 'selected' : ''); ?>>Admin</option>
              <option value="3" <?php echo e(request('permission') === '3' ? 'selected' : ''); ?>>Editor</option>
              <option value="6" <?php echo e(request('permission') === '6' ? 'selected' : ''); ?>>Member</option>
            </select>
          </div>
          <div class="col-6 col-md-2 mb-2">
            <select class="form-control" name="status">
              <option value="">Tất cả trạng thái</option>
              <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Đang hoạt động</option>
              <option value="inactive" <?php echo e(request('status') === 'inactive' ? 'selected' : ''); ?>>Ngừng hoạt động</option>
            </select>
          </div>
          <div class="col-12 col-md-1 mb-2 d-flex">
            <button type="submit" class="btn btn-primary mr-1">Lọc</button>
            <?php if(request()->hasAny(['key', 'department_id', 'permission', 'status'])): ?>
              <a href="<?php echo e(route('admin.impersonate.index')); ?>" class="btn btn-white" title="Xóa bộ lọc">Reset</a>
            <?php endif; ?>
          </div>
        </div>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
        <thead class="thead-light">
          <tr>
            <th>ID</th>
            <th>Mã NV</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Phòng ban</th>
            <th>Loại TK</th>
            <th>Trạng thái</th>
            <th>Số dư ví</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($item->id); ?></td>
            <td><?php echo e($item->employee_code ?: '--'); ?></td>
            <td><?php echo e($item->yourname ?: '--'); ?></td>
            <td><?php echo e($item->email); ?></td>
            <td><?php echo e($item->department?->name ?: '--'); ?></td>
            <td>
              <?php if((int) $item->permission <= 1): ?>
                <span class="badge badge-soft-danger">SuperAdmin</span>
              <?php elseif((int) $item->permission === 2): ?>
                <span class="badge badge-soft-primary">Admin</span>
              <?php elseif((int) $item->permission === 3): ?>
                <span class="badge badge-soft-info">Editor</span>
              <?php elseif((int) $item->permission === 6): ?>
                <span class="badge badge-soft-secondary">Member</span>
              <?php else: ?>
                --
              <?php endif; ?>
            </td>
            <td>
              <?php if($item->status === 'active'): ?>
                <span class="badge badge-soft-success">Đang hoạt động</span>
              <?php else: ?>
                <span class="badge badge-soft-danger">Ngừng hoạt động</span>
              <?php endif; ?>
            </td>
            <td><?php echo e(number_format($item->wallet?->balance ?? 0, 0, ',', '.')); ?>đ</td>
            <td class="text-right">
              <?php if((int) $item->id === (int) auth()->id()): ?>
                <span class="badge badge-soft-dark">Tài khoản hiện tại</span>
              <?php else: ?>
                <form method="POST" action="<?php echo e(route('admin.impersonate.start', $item)); ?>" class="d-inline">
                  <?php echo csrf_field(); ?>
                  <button type="submit" class="btn btn-sm btn-primary">
                    <i class="tio-sign-in mr-1"></i> Đăng nhập
                  </button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="9" class="text-center text-muted py-4">Không có người dùng phù hợp.</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="card-footer">
      <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted mb-2 mb-sm-0">
          Hiển thị <?php echo e($users->firstItem() ?? 0); ?> - <?php echo e($users->lastItem() ?? 0); ?> / <?php echo e($users->total()); ?> người dùng
        </div>
        <div>
          <?php echo e($users->links()); ?>

        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('account.layout.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/admin/impersonate/index.blade.php ENDPATH**/ ?>