<?php
/** @var array $pendingCrops */
/** @var array $pendingCalendars */
/** @var array $pendingCareStages */
/** @var array $currentUser */
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-clipboard-check me-2" style="color:var(--primary);"></i>Duyệt nội dung</h1>

<!-- Pending Crops -->
<h3 class="section-title"><i class="fas fa-leaf"></i> Cây trồng chờ duyệt</h3>
<div class="table-responsive mb-4">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Tên cây</th>
                    <th>Loại cây</th>
                    <th>Người gửi</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingCrops)): ?>
                    <tr><td colspan="4"><div class="empty-state py-3"><p class="mb-0 small">Không có cây trồng chờ duyệt</p></div></td></tr>
                <?php else: ?>
                    <?php foreach ($pendingCrops as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><?= htmlspecialchars($row['ten_loai'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['ten_can_bo']) ?></td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/duyet/cay-trong/<?= (int)$row['id'] ?>" class="d-inline">
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Duyệt</button>
                                </form>
                                <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectCropModal<?= (int)$row['id'] ?>">
                                    <i class="fas fa-times me-1"></i>Trả lại
                                </button>
                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectCropModal<?= (int)$row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog"><div class="modal-content">
                                        <form method="POST" action="<?= BASE_URL ?>/admin/tra-lai/cay-trong/<?= (int)$row['id'] ?>">
                                            <div class="modal-header"><h5 class="modal-title">Trả lại cây trồng</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <label class="form-label">Ghi chú cho cán bộ</label>
                                                <textarea name="ghi_chu" class="form-control" rows="3" placeholder="Lý do trả lại..."></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                <button class="btn btn-danger">Xác nhận trả lại</button>
                                            </div>
                                        </form>
                                    </div></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>

<!-- Pending Calendars -->
<h3 class="section-title"><i class="fas fa-calendar-alt"></i> Lịch thời vụ chờ duyệt</h3>
<div class="table-responsive mb-4">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Cây trồng</th>
                    <th>Vụ</th>
                    <th>Tháng</th>
                    <th>Giai đoạn</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingCalendars)): ?>
                    <tr><td colspan="5"><div class="empty-state py-3"><p class="mb-0 small">Không có lịch chờ duyệt</p></div></td></tr>
                <?php else: ?>
                    <?php foreach ($pendingCalendars as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><span class="season-chip" style="font-size:.78rem; padding:.2rem .5rem;"><?= htmlspecialchars($row['ten_vu']) ?></span></td>
                            <td>T<?= (int)$row['thang_xuat_hien'] ?></td>
                            <td><?= htmlspecialchars($row['giai_doan']) ?></td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/duyet/lich/<?= (int)$row['id'] ?>" class="d-inline">
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Duyệt</button>
                                </form>
                                <form method="POST" action="<?= BASE_URL ?>/admin/tra-lai/lich/<?= (int)$row['id'] ?>" class="d-inline"
                                      onsubmit="return confirm('Xác nhận trả lại bản ghi này?')">
                                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-times me-1"></i>Trả lại</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>

<!-- Pending Care Stages -->
<h3 class="section-title"><i class="fas fa-book-open"></i> Kỹ thuật chăm sóc chờ duyệt</h3>
<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Cây trồng</th>
                    <th>Thứ tự</th>
                    <th>Giai đoạn</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingCareStages)): ?>
                    <tr><td colspan="4"><div class="empty-state py-3"><p class="mb-0 small">Không có kỹ thuật chờ duyệt</p></div></td></tr>
                <?php else: ?>
                    <?php foreach ($pendingCareStages as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><span class="badge bg-secondary"><?= (int)$row['thu_tu'] ?></span></td>
                            <td><?= htmlspecialchars($row['ten_giai_doan']) ?></td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/duyet/ky-thuat/<?= (int)$row['id'] ?>" class="d-inline">
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Duyệt</button>
                                </form>
                                <form method="POST" action="<?= BASE_URL ?>/admin/tra-lai/ky-thuat/<?= (int)$row['id'] ?>" class="d-inline"
                                      onsubmit="return confirm('Xác nhận trả lại bản ghi này?')">
                                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-times me-1"></i>Trả lại</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>
