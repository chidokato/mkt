    <div class="table-responsive">
      <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
        <thead class="thead-light">
          <tr>
            <th>ID</th>
            <th>Mã NV</th>
            <th>Họ tên</th>
            <th>Phòng / nhóm</th>
            <th>Sàn / chi nhánh</th>
            <th>Công ty</th>
            <th>Chức vụ</th>
            <th>Loại TK</th>
            <th>KPI</th>
            <th>Trạng thái</th>
            <th>MKT</th>
            <th>Ngày tạo</th>
            <th class="text-right"></th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($item->id); ?></td>
            <td><?php echo e($item->employee_code); ?></td>
            <td><?php echo e($item->yourname); ?></td>
            <td><?php echo e($item->department?->name ?: '--'); ?></td>
            <td><?php echo e($item->departmentlv2?->name ?: '--'); ?></td>
            <td><?php echo e($item->departmentlv1?->name ?: '--'); ?></td>
            <td>
              <?php if((int) $item->rank === 1): ?>
                Giám đốc
              <?php elseif((int) $item->rank === 2): ?>
                Trưởng phòng
              <?php elseif((int) $item->rank === 3): ?>
                Nhân viên
              <?php else: ?>
                --
              <?php endif; ?>
            </td>
            <td>
              <?php if((int) $item->permission === 1): ?>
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
            <td><?php echo e($item->kpi ?: '--'); ?></td>
            <td>
                <div class="d-inline-flex align-items-center">
                  <label class="user-status-switch">
                    <input
                      type="checkbox"
                      class="js-user-status-toggle"
                      data-url="<?php echo e(route('account.users.toggleStatus', $item)); ?>"
                      <?php echo e($item->status === 'active' ? 'checked' : ''); ?>

                    >
                    <span class="user-status-switch__slider"></span>
                  </label>
                </div>
            </td>
            <td>
                <div class="d-inline-flex align-items-center">
                  <label class="user-status-switch">
                    <input
                      type="checkbox"
                      class="js-user-marketing-toggle"
                      data-url="<?php echo e(route('account.users.toggleMarketing', $item)); ?>"
                      <?php echo e($item->allow_marketing ? 'checked' : ''); ?>

                    >
                    <span class="user-status-switch__slider"></span>
                  </label>
                </div>
            </td>
            <td><?php echo e($item->created_at); ?></td>
            <td class="text-right">
              <a href="<?php echo e(route('account.users.edit', $item)); ?>" class="btn btn-sm btn-white">Sửa</a>
              <form action="<?php echo e(route('account.users.destroy', $item)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn muốn xóa người dùng này?')">Xóa</button>
              </form>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="13" class="text-center text-muted">Không có người dùng phù hợp.</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="card-footer">
      <div class="row align-items-center">
        <div class="col-sm mb-2 mb-sm-0 text-muted">
          Hiển thị <?php echo e($users->firstItem() ?? 0); ?> - <?php echo e($users->lastItem() ?? 0); ?> / <?php echo e($users->total()); ?> bản ghi
        </div>
        <div class="col-sm-auto">
          <?php echo e($users->links()); ?>

        </div>
      </div>
    </div>
<?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/users/_table.blade.php ENDPATH**/ ?>