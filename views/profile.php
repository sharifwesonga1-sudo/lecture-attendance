<?php $pageName = 'Profile'; include __DIR__ . '/layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-person-circle me-2"></i>My Profile</h1></div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-5">
                <?php $photo = $user['photo'] ? BASE_URL . '/uploads/photos/' . $user['photo'] : ''; ?>
                <div class="mb-3">
                    <?php if ($photo): ?>
                        <img src="<?= $photo ?>" class="rounded-circle" width="150" height="150" style="object-fit: cover;" alt="Profile">
                    <?php else: ?>
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px; font-size: 3rem;">
                            <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <h5 class="fw-bold mb-1"><?= clean($user['first_name'] . ' ' . $user['last_name']) ?></h5>
                <p class="text-muted mb-2"><?= clean($user['email']) ?></p>
                <span class="badge bg-primary-subtle text-primary px-3 py-2"><?= ucfirst(currentRole()) ?></span>
                <?php if ($profile): ?>
                    <div class="mt-3 text-muted small">
                        <?php if (isset($profile['student_id'])): ?>
                            <div><strong>Student ID:</strong> <?= clean($profile['student_id']) ?></div>
                            <div><strong>PIN:</strong> <?= clean($profile['pin_code']) ?></div>
                        <?php elseif (isset($profile['staff_id'])): ?>
                            <div><strong>Staff ID:</strong> <?= clean($profile['staff_id']) ?></div>
                            <div><strong>Title:</strong> <?= clean($profile['title']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-person me-2"></i>Update Profile</h6></div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=profile" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="update">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">First Name *</label><input type="text" class="form-control" name="first_name" value="<?= clean($user['first_name']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Last Name *</label><input type="text" class="form-control" name="last_name" value="<?= clean($user['last_name']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= clean($user['email']) ?>" disabled></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input type="text" class="form-control" name="phone" value="<?= clean($user['phone'] ?? '') ?>"></div>
                        <div class="col-md-6"><label class="form-label">Profile Photo</label><input type="file" class="form-control" name="photo" accept="image/*"></div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-check-lg me-1"></i>Update Profile</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-lock me-2"></i>Change Password</h6></div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=profile">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="password">
                    <div class="mb-3"><label class="form-label">Current Password *</label><input type="password" class="form-control" name="current_password" required></div>
                    <div class="mb-3"><label class="form-label">New Password *</label><input type="password" class="form-control" name="new_password" minlength="8" required></div>
                    <div class="mb-3"><label class="form-label">Confirm Password *</label><input type="password" class="form-control" name="confirm_password" required></div>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-key me-1"></i>Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>
