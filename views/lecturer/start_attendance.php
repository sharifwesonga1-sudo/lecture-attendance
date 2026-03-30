<?php $pageName = 'Start Attendance'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-play-circle me-2"></i>Start Attendance Session</h1></div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-clipboard-plus me-2"></i>New Session</h6></div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=attendance&action=start">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Course *</label>
                        <select class="form-select" name="course_id" required <?= empty($courses) ? 'disabled' : '' ?>>
                            <?php if (empty($courses)): ?>
                                <option value="">No courses assigned yet</option>
                            <?php else: ?>
                                <option value="">Select Course</option>
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= $c['course_id'] ?>" <?= (isset($courseId) && $courseId == $c['course_id']) ? 'selected' : '' ?>>
                                        <?= clean($c['course_code'] . ' - ' . $c['course_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attendance Method</label>
                        <select class="form-select" name="method">
                            <option value="manual">Manual (Lecturer marks)</option>
                            <option value="pin">PIN Check-in (Students enter PIN)</option>
                            <option value="qr">QR Code Check-in</option>
                            <option value="mixed">Mixed (All methods)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Late After (minutes)</label>
                        <input type="number" class="form-control" name="late_after_minutes" value="<?= getSetting('late_threshold_minutes', 15) ?>" min="5" max="60">
                    </div>
                    <?php if (isset($timetableId)): ?>
                        <input type="hidden" name="timetable_id" value="<?= (int)$timetableId ?>">
                    <?php endif; ?>
                    <button type="submit" class="btn btn-success w-100 btn-lg"><i class="bi bi-play-fill me-2"></i>Start Session</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
