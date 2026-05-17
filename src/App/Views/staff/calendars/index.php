<?php
/** @var array $crops */
/** @var array $seasons */
/** @var array $records */
/** @var array $currentUser */
function calStatusBadge($status) {
    return match($status) {
        'da_duyet' => '<span class="status-badge status-approved">Đã duyệt</span>',
        'cho_duyet' => '<span class="status-badge status-pending">Chờ duyệt</span>',
        'tra_lai' => '<span class="status-badge status-rejected">Trả lại</span>',
        default => '<span class="status-badge status-draft">' . htmlspecialchars($status) . '</span>',
    };
}
?>

<h1 class="h4 fw-bold mb-4"><i class="fas fa-calendar-alt me-2" style="color:var(--primary);"></i>Cập nhật lịch thời vụ</h1>

<!-- Add Form -->
<div class="card-custom mb-4">
    <div class="card-header-custom"><i class="fas fa-plus me-1"></i> Thêm lịch thời vụ mới</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/lich-thoi-vu/luu" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cây trồng <span class="text-danger">*</span></label>
                <select class="form-select" name="id_cay" required>
                    <option value="">— Chọn cây —</option>
                    <?php foreach ($crops as $crop): ?>
                        <option value="<?= (int)$crop['id'] ?>"><?= htmlspecialchars($crop['ten_cay']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Vụ mùa <span class="text-danger">*</span></label>
                <select class="form-select" name="id_vu" required>
                    <option value="">— Chọn vụ —</option>
                    <?php foreach ($seasons as $season): ?>
                        <option value="<?= (int)$season['id'] ?>"><?= htmlspecialchars($season['ten_vu']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tháng <span class="text-danger">*</span></label>
                <input type="number" min="1" max="12" name="thang_xuat_hien" class="form-control" placeholder="1–12" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Giai đoạn <span class="text-danger">*</span></label>
                <input type="text" name="giai_doan" class="form-control" placeholder="Làm đất, Gieo, Thu hoạch..." required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Việc cần làm <span class="text-danger">*</span></label>
                <textarea name="viec_can_lam" class="form-control" rows="2" placeholder="Mô tả các công việc cần thực hiện..." required></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lưu ý</label>
                <textarea name="luu_y" class="form-control" rows="2" placeholder="Những điểm cần chú ý đặc biệt..."></textarea>
            </div>
            <div class="col-12">
                <button class="btn btn-primary-custom"><i class="fas fa-save me-1"></i>Thêm lịch và gửi duyệt</button>
            </div>
        </form>
    </div>
</div>

<!-- List -->
<h3 class="section-title"><i class="fas fa-list"></i> Danh sách lịch thời vụ đã tạo</h3>
<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Cây trồng</th>
                    <th>Vụ</th>
                    <th>Tháng</th>
                    <th>Giai đoạn</th>
                    <th >Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="5">
                        <div class="empty-state py-4">
                            <i class="fas fa-calendar-times d-block"></i>
                            <p class="mb-0">Chưa có bản ghi lịch thời vụ.</p>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($records as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><span class="season-chip" style="font-size:.78rem; padding:.2rem .5rem;"><?= htmlspecialchars($row['ten_vu']) ?></span></td>
                            <td><strong style="color:var(--primary);">T<?= (int)$row['thang_xuat_hien'] ?></strong></td>
                            <td><?= htmlspecialchars($row['giai_doan']) ?></td>
                            <td><?= calStatusBadge($row['trang_thai']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>
