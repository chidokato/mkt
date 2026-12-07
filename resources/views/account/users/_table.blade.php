    <!-- Mobile Cards (< 768px) -->
    <div class="d-block d-md-none">
      @forelse($users as $item)
        <div class="card border-0 mb-2" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
          <div class="card-body" style="padding: 10px 12px;">
            <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
              <div class="min-w-0">
                <span class="font-weight-bold text-dark" style="font-size: 13.5px;">{{ $item->yourname }}</span>
                @if($item->employee_code)
                  <span class="text-muted" style="font-size: 11px;">• {{ $item->employee_code }}</span>
                @endif
              </div>
              <div class="flex-shrink-0">
                @if((int) $item->permission === 1)
                  <span class="badge badge-soft-danger rounded-pill" style="font-size: 10px;">SuperAdmin</span>
                @elseif((int) $item->permission === 2)
                  <span class="badge badge-soft-primary rounded-pill" style="font-size: 10px;">Admin</span>
                @elseif((int) $item->permission === 3)
                  <span class="badge badge-soft-info rounded-pill" style="font-size: 10px;">Editor</span>
                @elseif((int) $item->permission === 6)
                  <span class="badge badge-soft-secondary rounded-pill" style="font-size: 10px;">Member</span>
                @endif
              </div>
            </div>

            <div class="text-muted text-truncate" style="font-size: 11px; margin-top: 2px;">
              {{ $item->department?->name ?: '--' }}
              @if($item->departmentlv2?->name) • {{ $item->departmentlv2->name }} @endif
              @if((int)$item->rank === 1) • Giám đốc @elseif((int)$item->rank === 2) • Trưởng phòng @elseif((int)$item->rank === 3) • Nhân viên @endif
              @if($item->kpi) • KPI: <strong class="text-primary">{{ $item->kpi }}</strong> @endif
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2 pt-2" style="border-top: 1px solid #f1f5f9;">
              <div class="d-flex align-items-center" style="gap: 12px;">
                <label class="d-inline-flex align-items-center mb-0" style="gap: 5px; font-size: 11px; color: #475569;">
                  <span>Active</span>
                  <span class="user-status-switch" style="transform: scale(0.82); transform-origin: left center;">
                    <input type="checkbox" class="js-user-status-toggle" data-url="{{ route('account.users.toggleStatus', $item) }}" {{ $item->status === 'active' ? 'checked' : '' }}>
                    <span class="user-status-switch__slider"></span>
                  </span>
                </label>
                <label class="d-inline-flex align-items-center mb-0" style="gap: 5px; font-size: 11px; color: #475569;">
                  <span>MKT</span>
                  <span class="user-status-switch" style="transform: scale(0.82); transform-origin: left center;">
                    <input type="checkbox" class="js-user-marketing-toggle" data-url="{{ route('account.users.toggleMarketing', $item) }}" {{ $item->allow_marketing ? 'checked' : '' }}>
                    <span class="user-status-switch__slider"></span>
                  </span>
                </label>
              </div>
              <div class="d-flex align-items-center" style="gap: 6px;">
                <a href="{{ route('account.users.edit', $item) }}" class="btn btn-xs btn-white border" style="border-radius: 8px; padding: 3px 9px; font-size: 11px;">Sửa</a>
                <form action="{{ route('account.users.destroy', $item) }}" method="POST" class="d-inline mb-0">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-xs btn-soft-danger" onclick="return confirm('Bạn muốn xóa người dùng này?')" style="border-radius: 8px; padding: 3px 9px; font-size: 11px;">Xóa</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="card border-0 p-4 text-center text-muted" style="border-radius: 14px;">
          Không có người dùng phù hợp.
        </div>
      @endforelse
    </div>

    <div class="table-responsive d-none d-md-block">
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
          @forelse($users as $item)
          <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->employee_code }}</td>
            <td>{{ $item->yourname }}</td>
            <td>{{ $item->department?->name ?: '--' }}</td>
            <td>{{ $item->departmentlv2?->name ?: '--' }}</td>
            <td>{{ $item->departmentlv1?->name ?: '--' }}</td>
            <td>
              @if((int) $item->rank === 1)
                Giám đốc
              @elseif((int) $item->rank === 2)
                Trưởng phòng
              @elseif((int) $item->rank === 3)
                Nhân viên
              @else
                --
              @endif
            </td>
            <td>
              @if((int) $item->permission === 1)
                <span class="badge badge-soft-danger">SuperAdmin</span>
              @elseif((int) $item->permission === 2)
                <span class="badge badge-soft-primary">Admin</span>
              @elseif((int) $item->permission === 3)
                <span class="badge badge-soft-info">Editor</span>
              @elseif((int) $item->permission === 6)
                <span class="badge badge-soft-secondary">Member</span>
              @else
                --
              @endif
            </td>
            <td>{{ $item->kpi ?: '--' }}</td>
            <td>
                <div class="d-inline-flex align-items-center">
                  <label class="user-status-switch">
                    <input
                      type="checkbox"
                      class="js-user-status-toggle"
                      data-url="{{ route('account.users.toggleStatus', $item) }}"
                      {{ $item->status === 'active' ? 'checked' : '' }}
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
                      data-url="{{ route('account.users.toggleMarketing', $item) }}"
                      {{ $item->allow_marketing ? 'checked' : '' }}
                    >
                    <span class="user-status-switch__slider"></span>
                  </label>
                </div>
            </td>
            <td>{{ $item->created_at }}</td>
            <td class="text-right">
              <a href="{{ route('account.users.edit', $item) }}" class="btn btn-sm btn-white">Sửa</a>
              <form action="{{ route('account.users.destroy', $item) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn muốn xóa người dùng này?')">Xóa</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="13" class="text-center text-muted">Không có người dùng phù hợp.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card-footer">
      <div class="row align-items-center">
        <div class="col-sm mb-2 mb-sm-0 text-muted text-center text-sm-left" style="font-size: 12px;">
          Hiển thị {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} / {{ $users->total() }} bản ghi
        </div>
        <div class="col-sm-auto d-flex justify-content-center">
          {{ $users->onEachSide(1)->links() }}
        </div>
      </div>
    </div>
