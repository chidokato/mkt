<?php $__env->startSection('content'); ?>
<div class="content container-fluid">
  <div class="page-header">
    <div class="row align-items-end">
      <div class="col-sm mb-2 mb-sm-0">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-no-gutter">
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="./">Trang chủ</a></li>
            <li class="breadcrumb-item">Cấu hình</li>
            <li class="breadcrumb-item active" aria-current="page">Nhà cung cấp</li>
          </ol>
        </nav>
        <h1 class="page-header-title">Nhà cung cấp</h1>
      </div>
      <div class="col-sm-auto">
        <a class="btn btn-primary" href="<?php echo e(route('suppliers.create')); ?>">
          <i class="tio-add mr-1"></i> <?php echo e(__('lang.add')); ?>

        </a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="table-responsive">
      <?php if(count($suppliers) > 0): ?>
      <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
        <thead class="thead-light">
          <tr>
            <th></th>
            <th>Tên nhà cung cấp</th>
            <th>Mã</th>
            <th>Thứ tự</th>
            <th>Người tạo</th>
            <th>Ngày tạo</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php dequymenu($suppliers, 0, $str = ''); ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="p-4 text-center text-muted">Chưa có dữ liệu nhà cung cấp.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php
function dequymenu($menulist, $parent = 0, $str = '')
{
    foreach ($menulist as $val) {
        if ($val['parent'] == $parent) {
            ?>
            <tr>
              <td><?php echo isset($val->img) ? '<img data-action="zoom" src="data/menu/'.$val->img.'" class="avatar avatar-xs" alt="">' : ''; ?></td>
              <td><?php echo e($str); ?><?php echo e($val->name); ?></td>
              <td><?php echo e($val->code); ?></td>
              <td><?php echo e($val->view); ?></td>
              <td><?php echo e($val->user?->name); ?></td>
              <td><?php echo e(date('d/m/Y', strtotime($val->created_at))); ?></td>
              <td class="text-right">
                <a href="<?php echo e(route('suppliers.duplicate', $val->id)); ?>" class="btn btn-sm btn-white">Nhân bản</a>
                <a href="<?php echo e(route('suppliers.edit', $val)); ?>" class="btn btn-sm btn-white">Sửa</a>
                <form action="<?php echo e(route('suppliers.destroy', $val)); ?>" method="POST" class="d-inline">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" onclick="return confirm('Bạn chắc chắn?')" class="btn btn-sm btn-danger">Xóa</button>
                </form>
              </td>
            </tr>
            <?php
            dequymenu($menulist, $val['id'], $str . '|----- ');
        }
    }
}
?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('account.layout.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/admin/suppliers/index.blade.php ENDPATH**/ ?>