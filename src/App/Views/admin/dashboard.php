<?php
/** @var array $stats */
/** @var array $pendingCrops */
/** @var array $pendingCalendars */
/** @var array $pendingCareStages */
/** @var array $currentUser */
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-tachometer-alt me-2" style="color:var(--primary);"></i>Bảng điều khiển quản trị</h1>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg">
        <div class="stat-card stat-green">
            <div class="stat-icon bg-green"><i class="fas fa-users"></i></div>
            <div class="stat-value"><?= (int)$stats['total_staff'] ?></div>
            <div class="stat-label">Tổng cán bộ</div>
        </div>
    </div>
    <div class="col-md-4 col-lg">
        <div class="stat-card stat-blue">
            <div class="stat-icon bg-blue"><i class="fas fa-user-check"></i></div>
            <div class="stat-value"><?= (int)$stats['active_staff'] ?></div>
            <div class="stat-label">Cán bộ hoạt động</div>
        </div>
    </div>
    <div class="col-md-4 col-lg">
        <div class="stat-card stat-orange">
            <div class="stat-icon bg-orange"><i class="fas fa-leaf"></i></div>
            <div class="stat-value"><?= (int)$stats['pending_crops'] ?></div>
            <div class="stat-label">Cây chờ duyệt</div>
        </div>
    </div>
    <div class="col-md-6 col-lg">
        <div class="stat-card stat-red">
            <div class="stat-icon bg-red"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-value"><?= (int)$stats['pending_calendars'] ?></div>
            <div class="stat-label">Lịch chờ duyệt</div>
        </div>
    </div>
    <div class="col-md-6 col-lg">
        <div class="stat-card stat-orange">
            <div class="stat-icon bg-orange"><i class="fas fa-book-open"></i></div>
            <div class="stat-value"><?= (int)$stats['pending_care_stages'] ?></div>
            <div class="stat-label">Kỹ thuật chờ duyệt</div>
        </div>
    </div>
</div>

<!-- Pending Items -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="fas fa-leaf me-1"></i> Cây trồng chờ duyệt</span>
                <?php if (!empty($pendingCrops)): ?>
                    <span class="badge bg-warning text-dark"><?= count($pendingCrops) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pendingCrops)): ?>
                    <div class="empty-state py-4"><p class="mb-0 small">Không có nội dung chờ duyệt</p></div>
                <?php else: ?>
                    <?php foreach ($pendingCrops as $row): ?>
                        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold" style="font-size:.88rem;"><?= htmlspecialchars($row['ten_cay']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($row['ten_can_bo']) ?></div>
                            </div>
                            <a href="<?= BASE_URL ?>/admin/duyet-noi-dung" class="btn btn-outline-custom btn-sm" style="font-size:.75rem;">Duyệt</a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt me-1"></i> Lịch thời vụ chờ duyệt</span>
                <?php if (!empty($pendingCalendars)): ?>
                    <span class="badge bg-warning text-dark"><?= count($pendingCalendars) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pendingCalendars)): ?>
                    <div class="empty-state py-4"><p class="mb-0 small">Không có nội dung chờ duyệt</p></div>
                <?php else: ?>
                    <?php foreach ($pendingCalendars as $row): ?>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-semibold" style="font-size:.88rem;"><?= htmlspecialchars($row['ten_cay']) ?></div>
                            <div class="small text-muted">T<?= (int)$row['thang_xuat_hien'] ?> — <?= htmlspecialchars($row['ten_don_vi']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="fas fa-book-open me-1"></i> Kỹ thuật chờ duyệt</span>
                <?php if (!empty($pendingCareStages)): ?>
                    <span class="badge bg-warning text-dark"><?= count($pendingCareStages) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pendingCareStages)): ?>
                    <div class="empty-state py-4"><p class="mb-0 small">Không có nội dung chờ duyệt</p></div>
                <?php else: ?>
                    <?php foreach ($pendingCareStages as $row): ?>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-semibold" style="font-size:.88rem;"><?= htmlspecialchars($row['ten_cay']) ?></div>
                            <div class="small text-muted">Bước <?= (int)$row['thu_tu'] ?> — <?= htmlspecialchars($row['ten_giai_doan']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
