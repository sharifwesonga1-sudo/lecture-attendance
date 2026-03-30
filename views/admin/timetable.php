<?php $pageName = 'Timetable'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-calendar-week me-2"></i>Timetable</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Timetable</li></ol></nav></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ttModal" onclick="resetTTForm()"><i class="bi bi-plus-lg me-1"></i>Add Entry</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>Day</th><th>Time</th><th>Course</th><th>Lecturer</th><th>Room</th><th>Semester</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($timetable as $t): ?>
                <tr>
                    <td><span class="badge bg-primary-subtle text-primary"><?= clean($t['day_of_week']) ?></span></td>
                    <td><?= date('H:i', strtotime($t['start_time'])) ?> - <?= date('H:i', strtotime($t['end_time'])) ?></td>
                    <td><strong><?= clean($t['course_code']) ?></strong><br><small class="text-muted"><?= clean($t['course_name']) ?></small></td>
                    <td><?= clean(($t['lecturer_title'] ?? '') . ' ' . $t['first_name'] . ' ' . $t['last_name']) ?></td>
                    <td><span class="badge bg-warning-subtle text-warning"><?= clean($t['room'] ?? 'TBA') ?></span></td>
                    <td>Sem <?= $t['semester'] ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/index.php?page=timetable&action=edit&id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>/index.php?page=timetable&action=delete&id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" onclick="return confirm('Delete this entry?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="ttModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=timetable&action=save">
        <?= csrfField() ?>
        <input type="hidden" name="id" id="ttId" value="<?= $editEntry['id'] ?? '' ?>">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-calendar-week me-2"></i><?= $editEntry ? 'Edit' : 'Add' ?> Timetable Entry</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Course *</label><select class="form-select" name="course_id" required><option value="">Select</option><?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>" <?= ($editEntry['course_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= clean($c['code'] . ' - ' . $c['name']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-6"><label class="form-label">Lecturer *</label><select class="form-select" name="lecturer_id" required><option value="">Select</option><?php foreach ($lecturers as $l): ?><option value="<?= $l['id'] ?>" <?= ($editEntry['lecturer_id'] ?? '') == $l['id'] ? 'selected' : '' ?>><?= clean($l['first_name'] . ' ' . $l['last_name']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><label class="form-label">Day *</label><select class="form-select" name="day_of_week" required><?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day): ?><option value="<?= $day ?>" <?= ($editEntry['day_of_week'] ?? '') === $day ? 'selected' : '' ?>><?= $day ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><label class="form-label">Start Time *</label><input type="time" class="form-control" name="start_time" value="<?= $editEntry['start_time'] ?? '08:00' ?>" required></div>
                <div class="col-md-4"><label class="form-label">End Time *</label><input type="time" class="form-control" name="end_time" value="<?= $editEntry['end_time'] ?? '10:00' ?>" required></div>
                <div class="col-md-4"><label class="form-label">Room</label><input type="text" class="form-control" name="room" value="<?= clean($editEntry['room'] ?? '') ?>" placeholder="e.g. LH1"></div>
                <div class="col-md-4"><label class="form-label">Semester</label><select class="form-select" name="semester"><option value="1" <?= ($editEntry['semester'] ?? '') === '1' ? 'selected' : '' ?>>Semester 1</option><option value="2" <?= ($editEntry['semester'] ?? '') === '2' ? 'selected' : '' ?>>Semester 2</option></select></div>
                <div class="col-md-4"><label class="form-label">Academic Year</label><input type="text" class="form-control" name="academic_year" value="<?= clean($editEntry['academic_year'] ?? getSetting('academic_year', '2025/2026')) ?>"></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save</button></div>
    </form>
</div></div></div>

<?php if ($editEntry): ?><script>document.addEventListener('DOMContentLoaded', function() { new bootstrap.Modal(document.getElementById('ttModal')).show(); });</script><?php endif; ?>
<script>function resetTTForm() { document.getElementById('ttId').value=''; }</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
