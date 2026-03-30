<?php $pageName = 'Check In'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-qr-code-scan me-2"></i>Attendance Check-In</h1></div>

<?php if (empty($activeSessions) && !$selectedSession): ?>
    <div class="card">
        <div class="card-body empty-state py-5">
            <i class="bi bi-clipboard-x display-1 d-block mb-3"></i>
            <h5>No Active Sessions</h5>
            <p class="text-muted">There are no active attendance sessions for your courses right now.</p>
        </div>
    </div>
<?php else: ?>

    <!-- Active Sessions List -->
    <?php if (!$selectedSession): ?>
    <div class="row g-3">
        <?php foreach ($activeSessions as $as): ?>
            <div class="col-md-6">
                <div class="card border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-success-subtle text-success"><i class="bi bi-broadcast me-1"></i>Active</span>
                            <span class="badge bg-primary-subtle text-primary"><?= ucfirst($as['method']) ?></span>
                        </div>
                        <h5 class="fw-bold"><?= clean($as['course_code']) ?></h5>
                        <p class="text-muted mb-3"><?= clean($as['course_name']) ?></p>
                        <p class="small text-muted"><i class="bi bi-clock me-1"></i>Started: <?= date('H:i', strtotime($as['start_time'])) ?></p>
                        <a href="<?= BASE_URL ?>/index.php?page=checkin&session_id=<?= $as['id'] ?>" class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Check In</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Check-in Form -->
    <?php if ($selectedSession): ?>
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-success-subtle">
                    <h6 class="mb-0 text-success"><i class="bi bi-check-circle me-2"></i>Check In: <?= clean($selectedSession['course_id']) ?></h6>
                </div>
                <div class="card-body">
                    <!-- QR Check-in (if QR token in URL) -->
                    <?php
                    $qrFromUrl = $_GET['qr'] ?? '';
                    if ($qrFromUrl && $qrFromUrl === $selectedSession['qr_token']):
                    ?>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=checkin">
                            <?= csrfField() ?>
                            <input type="hidden" name="session_id" value="<?= $selectedSession['id'] ?>">
                            <input type="hidden" name="method" value="qr">
                            <input type="hidden" name="qr_token" value="<?= clean($qrFromUrl) ?>">
                            <div class="text-center py-4">
                                <i class="bi bi-qr-code display-1 text-success d-block mb-3"></i>
                                <h5>QR Code Verified!</h5>
                                <p class="text-muted">Click below to confirm your check-in</p>
                                <button type="submit" class="btn btn-success btn-lg"><i class="bi bi-check-lg me-2"></i>Confirm Check-In</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <!-- PIN Check-in -->
                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=checkin">
                            <?= csrfField() ?>
                            <input type="hidden" name="session_id" value="<?= $selectedSession['id'] ?>">
                            <input type="hidden" name="method" value="pin">
                            <div class="text-center mb-4">
                                <i class="bi bi-shield-lock display-4 text-primary d-block mb-2"></i>
                                <p class="text-muted">Enter your 4-digit PIN to check in</p>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control form-control-lg text-center" name="pin" id="pinInput"
                                    maxlength="6" placeholder="Enter PIN" style="font-size: 1.5rem; letter-spacing: 8px;" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-success w-100 btn-lg"><i class="bi bi-check-lg me-2"></i>Check In with PIN</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>/index.php?page=checkin" class="text-decoration-none text-muted"><i class="bi bi-arrow-left me-1"></i>Back to Active Sessions</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
