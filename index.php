<?php 
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sacred Ties - Premium Matrimonial Profiles</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-5 fw-bold section-title">Matrimonial <span class="text-secondary text-primary">Registry</span></h1>
            <p class="text-muted mb-0"><i class="fa-solid fa-heart me-2 text-primary"></i> Connecting Souls, Creating Futures</p>
        </div>
        <a href="create.php" class="btn btn-primary d-flex align-items-center">
            <i class="fa-solid fa-plus-circle me-2"></i> Create New Profile
        </a>
    </div>

    <!-- Success/Error Notifications -->
    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm mb-4" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i> <strong>Success!</strong> Profile has been saved successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Photo</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Religion</th>
                    <th>Occupation</th>
                    <th>Phone</th>
                    <th class="text-center pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT id, full_name, gender, date_of_birth, religion, occupation, phone, photo FROM biodata ORDER BY id DESC";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0):
                    while($row = $result->fetch_assoc()):
                ?>
                <tr class="profile-row border-bottom">
                    <td class="ps-4 text-muted fw-bold">#<?= $row['id'] ?></td>
                    <td>
                        <?php if($row['photo'] && file_exists($row['photo'])): ?>
                            <img src="<?= $row['photo'] ?>" alt="Profile" class="profile-img-preview shadow-sm">
                        <?php else: ?>
                            <div class="profile-img-preview d-flex align-items-center justify-content-center bg-light text-muted border-secondary-subtle">
                                <i class="fa-solid fa-user-circle fa-2x"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><span class="fw-semibold text-dark"><?= htmlspecialchars($row['full_name']) ?></span></td>
                    <td>
                        <span class="badge badge-custom <?= strtolower($row['gender']) == 'male' ? 'badge-male' : 'badge-female' ?>">
                            <?= $row['gender'] ?>
                        </span>
                    </td>
                    <td><span class="text-muted"><i class="fa-regular fa-calendar-alt me-2"></i><?= date('j M Y', strtotime($row['date_of_birth'])) ?></span></td>
                    <td><span class="badge bg-light text-dark border rounded-pill"><?= htmlspecialchars($row['religion']) ?></span></td>
                    <td><span class="text-dark small"><i class="fa-solid fa-briefcase me-2 text-muted"></i><?= htmlspecialchars($row['occupation']) ?: 'N/A' ?></span></td>
                    <td><span class="text-muted small"><i class="fa-solid fa-phone me-2"></i><?= htmlspecialchars($row['phone']) ?></span></td>
                    <td class="text-center pe-4">
                        <div class="btn-group shadow-sm rounded-3 overflow-hidden">
                            <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-white text-info border-end" title="View Details">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-white text-warning border-end" title="Modify Profile">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-white text-danger" onclick="return confirm('Do you really want to remove this profile? This action is permanent.')" title="Remove Profile">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else: 
                ?>
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fa-solid fa-users-slash fa-4x text-light mb-4"></i>
                            <h4 class="text-muted">No records found</h4>
                            <p class="text-muted px-4">Begin by adding your first matrimonial profile to the registry.</p>
                            <a href="create.php" class="btn btn-outline-primary btn-sm rounded-pill mt-2">Get Started</a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<footer class="text-center pb-5 text-muted small">
    <p>&copy; <?= date('Y') ?> Sacred Ties Premium Matrimonial Registry. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
