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
        <div class="col-sm mb-2 mb-sm-0 text-muted">
          Hiển thị {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} / {{ $users->total() }} bản ghi
        </div>
        <div class="col-sm-auto">
          {{ $users->links() }}
        </div>
      </div>
    </div>
