<div id="mobileTaskCardsWrap" class="d-block d-md-none">
  <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php
      $expected = (float)($task->expected_costs ?? 0);
      $days     = (float)($task->days ?? 0);
      $rate     = (float)($task->rate ?? 0);
      $rowTotal = $expected * $days;
      $rowPaid  = $rowTotal * (1 - $rate / 100);

      $rank = isset($rank) ? (int)$rank : (int)(auth()->user()->rank ?? 0);
      $meId = (int)(auth()->id() ?? 0);
      $taskUserId = (int)($task->user ?? 0);
      $myDept = (int)(auth()->user()->department_id ?? 0);
      $taskDept = (int)($task->department_id ?? 0);
      $sameDept = ($myDept !== 0 && $taskDept !== 0 && $myDept === $taskDept);
      $isMine = ($taskUserId === $meId);
      $isHeld = ((int)($task->paid ?? 0) === 1);
      $isExtra = ((float)($task->extra_money ?? 0) > 0);
      $isSettled = ((int)($task->settled ?? 0) === 1);
      $isApproved = ((int)($task->approved ?? 0) === 1);

      $canHold = ($rank === 1) || ($rank === 2 && $sameDept) || ($rank === 3 && $isMine);
      $canRelease = ($rank === 1);
      $disabledPaid = (!$isApproved) || (!$canHold) || ($isHeld && !$canRelease);

      $disabledSettled = !auth()->check() || ($rank != 1 && (!$isExtra || !$isMine || $isSettled));
    ?>

    <div class="card border-0 js-mobile-task-card"
         onclick="openTaskDetailSheet(this)"
         data-id="<?php echo e($task->id); ?>"
         data-post="<?php echo e($task->Post->name ?? 'Chưa gắn dự án'); ?>"
         data-user="<?php echo e($task->handler->yourname ?? 'N/A'); ?>"
         data-dept="<?php echo e($task->department->name ?? ''); ?>"
         data-channel="<?php echo e($task->channel->name ?? ''); ?>"
         data-report="<?php echo e($task->Report->name ?? ''); ?>"
         data-days="<?php echo e((int)$days); ?>"
         data-rate="<?php echo e((int)$rate); ?>"
         data-expected="<?php echo e(number_format($rowTotal, 0, ',', '.')); ?>"
         data-paid-amount="<?php echo e(number_format($rowPaid, 0, ',', '.')); ?>"
         data-actual="<?php echo e(number_format((float)$task->actual_costs, 0, ',', '.')); ?>"
         data-refund="<?php echo e(number_format((float)$task->refund_money, 0, ',', '.')); ?>"
         data-extra="<?php echo e(number_format((float)$task->extra_money, 0, ',', '.')); ?>"
         data-has-extra="<?php echo e($isExtra ? 1 : 0); ?>"
         data-has-refund="<?php echo e(((float)$task->refund_money > 0) ? 1 : 0); ?>"
         data-content="<?php echo e($task->content ?? ''); ?>"
         data-approved="<?php echo e($isApproved ? 1 : 0); ?>"
         data-paid="<?php echo e($isHeld ? 1 : 0); ?>"
         data-settled="<?php echo e($isSettled ? 1 : 0); ?>"
         data-disabled-paid="<?php echo e($disabledPaid ? 1 : 0); ?>"
         data-disabled-settled="<?php echo e($disabledSettled ? 1 : 0); ?>"
         style="border-radius: 12px; margin-bottom: 7px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); cursor: pointer;">
      <div class="card-body" style="padding: 9px 12px;">
        <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
          <div class="font-weight-bold text-dark text-truncate" style="font-size: 13px; line-height: 1.25;">
            <?php echo e($task->Post->name ?? 'Chưa gắn dự án'); ?>

          </div>
          <?php if($isApproved): ?>
            <span class="badge badge-soft-success rounded-pill flex-shrink-0" style="font-size: 10px; padding: 2px 7px;">Đã duyệt</span>
          <?php else: ?>
            <span class="badge badge-soft-warning rounded-pill flex-shrink-0" style="font-size: 10px; padding: 2px 7px;">Chờ duyệt</span>
          <?php endif; ?>
        </div>

        <div class="text-muted text-truncate" style="font-size: 11px; margin-top: 2px;">
          <?php echo e($task->handler->yourname ?? 'N/A'); ?>

          <?php if($task->department): ?>
            • <?php echo e($task->department->name); ?>

          <?php endif; ?>
          <?php if($task->channel): ?>
            • <span class="text-primary font-weight-semi-bold"><?php echo e($task->channel->name); ?></span>
          <?php endif; ?>
          <?php if(!empty($showReportName) && $task->Report): ?>
            • <?php echo e($task->Report->name); ?>

          <?php endif; ?>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-top: 6px; padding-top: 6px; border-top: 1px solid #f1f5f9; font-size: 11.5px; gap: 8px;">
          <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <span class="text-muted">
              T.tế: <strong class="text-primary"><?php echo e(number_format((float)$task->actual_costs, 0, ',', '.')); ?>đ</strong>
            </span>
            <?php if($isExtra): ?>
              <span class="text-muted">
                Đ.thêm: <strong class="text-danger">+<?php echo e(number_format((float)$task->extra_money, 0, ',', '.')); ?>đ</strong>
              </span>
            <?php elseif((float)$task->refund_money > 0): ?>
              <span class="text-muted">
                T.lại: <strong class="text-success"><?php echo e(number_format((float)$task->refund_money, 0, ',', '.')); ?>đ</strong>
              </span>
            <?php endif; ?>
          </div>

          <span class="text-muted ml-auto" style="font-size: 11px;">
            Nộp: <strong class="<?php echo e($isHeld ? 'text-success' : 'text-danger'); ?>"><?php echo e(number_format($rowPaid, 0, ',', '.')); ?>đ</strong>
          </span>
        </div>
      </div>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card border-0 p-4 text-center text-muted" style="border-radius: 14px;">
      Không có chiến dịch nào trong bộ lọc này.
    </div>
  <?php endif; ?>
</div>

<?php if (! $__env->hasRenderedOnce('a83203be-8def-449d-911f-49888b60d6b0')): $__env->markAsRenderedOnce('a83203be-8def-449d-911f-49888b60d6b0'); ?>
<div id="taskDetailBackdrop" class="d-md-none" onclick="closeTaskDetailSheet()" style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); z-index: 1060; opacity: 0; visibility: hidden; transition: opacity .2s ease, visibility .2s ease;"></div>

<div id="taskDetailSheet" class="d-md-none" style="position: fixed; left: 0; right: 0; bottom: 0; z-index: 1065; background: #fff; border-radius: 22px 22px 0 0; max-height: 85vh; display: flex; flex-direction: column; transform: translateY(100%); transition: transform .25s cubic-bezier(0.2, 0.8, 0.2, 1); box-shadow: 0 -12px 36px rgba(15, 23, 42, 0.22);">
  <div style="width: 38px; height: 4px; background: #cbd5e1; border-radius: 999px; margin: 10px auto 4px; flex-shrink: 0;"></div>
  <div class="d-flex align-items-start justify-content-between px-3 pb-2 border-bottom" style="gap: 10px;">
    <div class="min-w-0">
      <div id="tdPostName" class="font-weight-bold text-dark" style="font-size: 15px; line-height: 1.3;"></div>
      <div id="tdSubInfo" class="text-muted mt-1" style="font-size: 12px;"></div>
    </div>
    <div class="d-flex align-items-center flex-shrink-0" style="gap: 6px;">
      <span id="tdApprovedBadge" class="badge rounded-pill px-2 py-1" style="font-size: 10.5px;"></span>
      <button type="button" onclick="closeTaskDetailSheet()" class="border-0 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; border-radius: 50%; background: #f1f5f9; color: #475569;">
        <i class="tio-clear"></i>
      </button>
    </div>
  </div>

  <div class="p-3" style="overflow-y: auto;">
    <div class="p-2 mb-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px !important;">
      <div class="d-flex justify-content-between py-1 border-bottom" style="font-size: 12.5px; border-color: #f1f5f9 !important;">
        <span class="text-muted">Số ngày chạy</span>
        <strong id="tdDays" class="text-dark"></strong>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom" style="font-size: 12.5px; border-color: #f1f5f9 !important;">
        <span class="text-muted">Tổng dự kiến</span>
        <strong id="tdExpected" class="text-dark"></strong>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom" style="font-size: 12.5px; border-color: #f1f5f9 !important;">
        <span class="text-muted">Tiền cần nộp <span id="tdRate"></span></span>
        <strong id="tdPaidAmount"></strong>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom" style="font-size: 12.5px; border-color: #f1f5f9 !important;">
        <span class="text-muted">Chi phí thực tế</span>
        <strong id="tdActual" class="text-primary"></strong>
      </div>
      <div id="tdRefundRow" class="justify-content-between py-1 border-bottom" style="display: none; font-size: 12.5px; border-color: #f1f5f9 !important;">
        <span class="text-muted">Tiền trả lại</span>
        <strong id="tdRefund" class="text-success"></strong>
      </div>
      <div id="tdExtraRow" class="justify-content-between py-1" style="display: none; font-size: 12.5px;">
        <span class="text-muted">Cần đóng thêm</span>
        <strong id="tdExtra" class="text-danger"></strong>
      </div>
    </div>

    <div id="tdNoteWrap" class="mb-3 p-2 rounded d-none" style="background: #fffbeb; border: 1px solid #fde68a; font-size: 12px; color: #92400e; border-radius: 12px !important;">
      <i class="tio-comment-text-outlined mr-1"></i><span id="tdNote"></span>
    </div>

    <div class="d-flex flex-column" style="gap: 8px;">
      <button type="button" id="tdBtnPaid" class="btn font-weight-bold py-2" style="border-radius: 12px; font-size: 13.5px;"></button>
      <button type="button" id="tdBtnSettled" class="btn font-weight-bold py-2 d-none" style="border-radius: 12px; font-size: 13.5px;"></button>
    </div>
  </div>
</div>

<script>
  var _currentMobileTaskId = null;

  function openTaskDetailSheet(el) {
    var d = el.dataset;
    _currentMobileTaskId = d.id;

    document.getElementById('tdPostName').textContent = d.post || '';
    var subParts = [d.user];
    if (d.dept) subParts.push(d.dept);
    if (d.channel) subParts.push(d.channel);
    if (d.report) subParts.push(d.report);
    document.getElementById('tdSubInfo').textContent = subParts.filter(Boolean).join(' • ');

    var badge = document.getElementById('tdApprovedBadge');
    if (d.approved === '1') {
      badge.className = 'badge badge-soft-success rounded-pill px-2 py-1';
      badge.textContent = 'Đã duyệt';
    } else {
      badge.className = 'badge badge-soft-warning rounded-pill px-2 py-1';
      badge.textContent = 'Chờ duyệt';
    }

    document.getElementById('tdDays').textContent = (d.days || '0') + ' ngày';
    document.getElementById('tdExpected').textContent = (d.expected || '0') + ' đ';
    document.getElementById('tdRate').textContent = d.rate ? '(Hỗ trợ ' + d.rate + '%)' : '';

    var paidEl = document.getElementById('tdPaidAmount');
    paidEl.textContent = (d.paidAmount || '0') + ' đ';
    paidEl.className = d.paid === '1' ? 'text-success' : 'text-danger';

    document.getElementById('tdActual').textContent = (d.actual || '0') + ' đ';

    var refundRow = document.getElementById('tdRefundRow');
    if (d.hasRefund === '1') {
      refundRow.style.display = 'flex';
      document.getElementById('tdRefund').textContent = '+' + d.refund + ' đ';
    } else {
      refundRow.style.display = 'none';
      document.getElementById('tdRefund').textContent = '';
    }

    var extraRow = document.getElementById('tdExtraRow');
    if (d.hasExtra === '1') {
      extraRow.style.display = 'flex';
      document.getElementById('tdExtra').textContent = '+' + d.extra + ' đ';
    } else {
      extraRow.style.display = 'none';
      document.getElementById('tdExtra').textContent = '';
    }

    var noteWrap = document.getElementById('tdNoteWrap');
    if (d.content && d.content.trim() !== '') {
      noteWrap.classList.remove('d-none');
      document.getElementById('tdNote').textContent = d.content;
    } else {
      noteWrap.classList.add('d-none');
    }

    // Nút Đóng tiền
    var btnPaid = document.getElementById('tdBtnPaid');
    var hasPaidSwitch = !!document.getElementById('holdSwitch' + d.id);
    if (!hasPaidSwitch) {
      btnPaid.classList.add('d-none');
    } else {
      btnPaid.classList.remove('d-none');
      if (d.paid === '1') {
        btnPaid.className = 'btn btn-soft-success font-weight-bold py-2';
        btnPaid.innerHTML = '<i class="tio-checkmark-circle mr-1"></i> Đã đóng tiền (' + d.paidAmount + ' đ)';
      } else {
        btnPaid.className = 'btn btn-primary font-weight-bold py-2';
        btnPaid.innerHTML = '<i class="tio-wallet-outlined mr-1"></i> Đóng tiền (' + d.paidAmount + ' đ)';
      }
      btnPaid.disabled = (d.disabledPaid === '1');
      btnPaid.onclick = function () {
        var sw = document.getElementById('holdSwitch' + _currentMobileTaskId);
        closeTaskDetailSheet();
        if (sw && !sw.disabled) {
          $(sw).trigger('click');
        }
      };
    }

    // Nút Nộp thêm / Tất toán
    var btnSettled = document.getElementById('tdBtnSettled');
    var rowEl = document.getElementById('row-' + d.id);
    var settledInput = rowEl ? rowEl.querySelector('.js-toggle-settled') : null;
    if (d.hasExtra === '1' && settledInput) {
      btnSettled.classList.remove('d-none');
      if (d.settled === '1') {
        btnSettled.className = 'btn btn-soft-success font-weight-bold py-2';
        btnSettled.innerHTML = '<i class="tio-checkmark-circle mr-1"></i> Đã nộp thêm / Tất toán';
      } else {
        btnSettled.className = 'btn btn-danger font-weight-bold py-2';
        btnSettled.innerHTML = '<i class="tio-money-vs mr-1"></i> Nộp thêm (' + d.extra + ' đ)';
      }
      btnSettled.disabled = (d.disabledSettled === '1');
      btnSettled.onclick = function () {
        closeTaskDetailSheet();
        if (settledInput && !settledInput.disabled) {
          $(settledInput).trigger('click');
        }
      };
    } else {
      btnSettled.classList.add('d-none');
    }

    var backdrop = document.getElementById('taskDetailBackdrop');
    var sheet = document.getElementById('taskDetailSheet');
    backdrop.style.opacity = '1';
    backdrop.style.visibility = 'visible';
    sheet.style.transform = 'translateY(0)';
  }

  function closeTaskDetailSheet() {
    var backdrop = document.getElementById('taskDetailBackdrop');
    var sheet = document.getElementById('taskDetailSheet');
    if (backdrop) {
      backdrop.style.opacity = '0';
      backdrop.style.visibility = 'hidden';
    }
    if (sheet) {
      sheet.style.transform = 'translateY(100%)';
    }
  }
</script>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/task/partials/_mobile_cards.blade.php ENDPATH**/ ?>