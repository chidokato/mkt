<?php $__env->startSection('content'); ?>
<div class="content container-fluid">
  <div class="page-header">
    <div class="row align-items-end">
      <div class="col-sm mb-2 mb-sm-0">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-no-gutter">
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="./">Trang chủ</a></li>
            <li class="breadcrumb-item">Cấu hình</li>
            <li class="breadcrumb-item active" aria-current="page">Kênh chạy</li>
          </ol>
        </nav>
        <h1 class="page-header-title">Kênh chạy</h1>
      </div>
      <div class="col-sm-auto">
        <a class="btn btn-primary" href="<?php echo e(route('channels.create')); ?>">
          <i class="tio-add mr-1"></i> <?php echo e(__('lang.add')); ?>

        </a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="table-responsive">
      <?php if(count($channels) > 0): ?>
      <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
        <thead class="thead-light">
          <tr>
            <th></th>
            <th>Tên kênh</th>
            <th>Mã</th>
            <th>Người tạo</th>
            <th>Ngày tạo</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php dequymenu($channels, 0, $str = ''); ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="p-4 text-center text-muted">Chưa có dữ liệu kênh chạy.</div>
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
              <td><?php echo e($val->user?->name); ?></td>
              <td><?php echo e(date('d/m/Y', strtotime($val->created_at))); ?></td>
              <td class="text-right">
                <a href="<?php echo e(route('channels.duplicate', $val->id)); ?>" class="btn btn-sm btn-white">Nhân bản</a>
                <a href="<?php echo e(route('channels.edit', $val)); ?>" class="btn btn-sm btn-white">Sửa</a>
                <button type="button" class="del btn btn-sm btn-danger" data-id="<?php echo e($val->id); ?>">Xóa</button>
              </td>
            </tr>
            <?php
            dequymenu($menulist, $val['id'], $str . '|-----');
        }
    }
}
?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
$(document).ready(function () {
    $(document).on('click', '.del', function () {
        var id = $(this).data('id');
        if (!confirm('Bạn chắc chắn muốn xóa?')) return;
        var row = $(this).closest('tr');
        $.ajax({
            url: '<?php echo e(url("admin/channels")); ?>/' + id,
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                _method: 'DELETE'
            },
            success: function () {
                row.remove();
            },
            error: function () {
                alert('Không thể xóa kênh này!');
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('account.layout.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/admin/channels/index.blade.php ENDPATH**/ ?>