<?php 
include 'config.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM biodata WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Sacred Ties Registry</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-5 fw-bold section-title">Modifying <span class="text-secondary text-primary">Registry</span></h1>
            <p class="text-muted"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i> Updating profile ID: #<?= $data['id'] ?></p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary d-flex align-items-center rounded-pill">
            <i class="fa-solid fa-chevron-left me-2"></i> Cancel Changes
        </a>
    </div>

    <form action="update.php" method="POST" enctype="multipart/form-data" class="p-4 bg-white rounded-4 shadow-sm border border-light">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        
        <!-- Personal Information -->
        <h4 class="mb-4 text-primary d-flex align-items-center border-bottom pb-2">
            <div class="bg-primary text-white p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa-solid fa-user small"></i>
            </div>
            <span>Personal Data</span>
        </h4>
        <div class="row g-4 mb-5">
            <div class="col-md-6 text-center mb-4">
                <div class="mb-3">
                    <?php if($data['photo']): ?>
                        <img src="<?= $data['photo'] ?>" alt="Profile" class="img-thumbnail rounded-4 shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="d-inline-flex bg-light text-muted border border-secondary p-4 rounded-4 shadow-sm align-items-center justify-content-center" style="width: 150px; height: 150px;">
                            <i class="fa-solid fa-user-circle fa-6x"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <label class="form-label fw-bold small text-uppercase text-muted d-block"><i class="fa-solid fa-camera me-2"></i>Replace Profile Image</label>
                <div class="input-group px-md-5">
                    <input type="file" name="photo" class="form-control rounded-pill" accept="image/*">
                </div>
                <small class="text-muted d-block mt-2">Leave blank to keep current photo.</small>
            </div>
            
            <div class="col-md-6 align-self-center">
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-id-card me-2"></i>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($data['full_name']) ?>" required>
                </div>
                <div>
                    <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-venus-mars me-2"></i>Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="Male" <?= $data['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $data['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= $data['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-calendar-day me-2"></i>Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="<?= $data['date_of_birth'] ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-heart-pulse me-2"></i>Marital Status</label>
                <input type="text" name="marital_status" class="form-control" value="<?= htmlspecialchars($data['marital_status']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-ruler-vertical me-2"></i>Height (ft/in)</label>
                <input type="text" name="height" class="form-control" value="<?= htmlspecialchars($data['height']) ?>">
            </div>
        </div>

        <!-- Social & Professional -->
        <h4 class="mb-4 text-primary d-flex align-items-center border-bottom pb-2">
            <div class="bg-primary text-white p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa-solid fa-briefcase small"></i>
            </div>
            <span>Career & Society</span>
        </h4>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-pray me-2"></i>Religion</label>
                <input type="text" name="religion" class="form-control" value="<?= htmlspecialchars($data['religion']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-users me-2"></i>Caste / Sub-caste</label>
                <input type="text" name="caste" class="form-control" value="<?= htmlspecialchars($data['caste']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-graduation-cap me-2"></i>Education</label>
                <input type="text" name="education" class="form-control" value="<?= htmlspecialchars($data['education']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-user-tie me-2"></i>Occupation</label>
                <input type="text" name="occupation" class="form-control" value="<?= htmlspecialchars($data['occupation']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-coins me-2"></i>Annual Income ($)</label>
                <input type="number" step="0.01" name="annual_income" class="form-control" value="<?= $data['annual_income'] ?>">
            </div>
        </div>

        <!-- Family & Contact -->
        <h4 class="mb-4 text-primary d-flex align-items-center border-bottom pb-2">
            <div class="bg-primary text-white p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa-solid fa-map-location-dot small"></i>
            </div>
            <span>Contact Information</span>
        </h4>
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted">Father's Name</label>
                <input type="text" name="father_name" class="form-control" value="<?= htmlspecialchars($data['father_name']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted">Mother's Name</label>
                <input type="text" name="mother_name" class="form-control" value="<?= htmlspecialchars($data['mother_name']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-phone me-2"></i>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($data['phone']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-envelope me-2"></i>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-home me-2"></i>Address</label>
                <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($data['address']) ?></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 pt-5 border-top border-light mt-5">
            <a href="index.php" class="btn btn-light rounded-pill px-5 text-muted">Cancel</a>
            <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 shadow-lg">Commit Full Update</button>
        </div>
    </form>
</div>

<footer class="text-center pb-5 text-muted small mt-5">
    <p>&copy; <?= date('Y') ?> Sacred Ties Premium Matrimonial Registry.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
$stmt->close();
$conn->close(); 
?>
