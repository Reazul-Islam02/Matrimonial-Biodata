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
    <title>Profile Details - Sacred Ties Registry</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-hero {
            background: linear-gradient(rgba(139, 43, 82, 0.05), rgba(139, 43, 82, 0.15));
            border-radius: 20px;
            padding: 3rem;
            margin-bottom: 3rem;
        }
        .profile-main-img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .info-card {
            border: none;
            border-radius: 16px;
            background: #fff;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-5 fw-bold section-title">Profile <span class="text-secondary text-primary">Overview</span></h1>
            <p class="text-muted"><i class="fa-solid fa-folder-open me-2 text-primary"></i> Viewing data for registry ID: #<?= $data['id'] ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-secondary rounded-pill">
                <i class="fa-solid fa-chevron-left me-2"></i> Dashboard
            </a>
            <a href="edit.php?id=<?= $data['id'] ?>" class="btn btn-primary rounded-pill">
                <i class="fa-solid fa-pen-to-square me-2"></i> Edit Details
            </a>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="profile-hero text-center mb-5">
        <div class="mb-4">
            <?php if($data['photo']): ?>
                <img src="<?= $data['photo'] ?>" alt="Profile" class="profile-main-img rounded-circle">
            <?php else: ?>
                <div class="d-inline-flex bg-white text-muted profile-main-img rounded-circle align-items-center justify-content-center">
                    <i class="fa-solid fa-user-circle fa-8x"></i>
                </div>
            <?php endif; ?>
        </div>
        <h2 class="display-6 fw-bold text-primary mb-1"><?= htmlspecialchars($data['full_name']) ?></h2>
        <div class="d-flex justify-content-center gap-3">
            <span class="badge badge-custom <?= strtolower($data['gender']) == 'male' ? 'badge-male' : 'badge-female' ?> fs-6">
                <?= $data['gender'] ?>
            </span>
            <span class="badge bg-white text-dark border badge-custom fs-6"><?= date('j M Y', strtotime($data['date_of_birth'])) ?></span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <!-- Social Info -->
        <div class="col-md-4">
            <div class="info-card">
                <h5 class="text-primary border-bottom pb-3 mb-4 d-flex align-items-center">
                    <i class="fa-solid fa-hands-praying me-3"></i> Religious Data
                </h5>
                <p class="mb-3"><strong>Religion:</strong><br><span class="text-muted"><?= htmlspecialchars($data['religion']) ?></span></p>
                <p class="mb-3"><strong>Caste:</strong><br><span class="text-muted"><?= htmlspecialchars($data['caste']) ?: 'Not provided' ?></span></p>
                <p class="mb-0"><strong>Status:</strong><br><span class="text-muted"><?= htmlspecialchars($data['marital_status']) ?></span></p>
            </div>
        </div>
        <!-- Career Info -->
        <div class="col-md-4">
            <div class="info-card">
                <h5 class="text-primary border-bottom pb-3 mb-4 d-flex align-items-center">
                    <i class="fa-solid fa-graduation-cap me-3"></i> Career Details
                </h5>
                <p class="mb-3"><strong>Education:</strong><br><span class="text-muted"><?= htmlspecialchars($data['education']) ?: 'N/A' ?></span></p>
                <p class="mb-3"><strong>Occupation:</strong><br><span class="text-muted"><?= htmlspecialchars($data['occupation']) ?: 'N/A' ?></span></p>
                <p class="mb-0"><strong>Wealth Index:</strong><br><span class="text-muted"><?= $data['annual_income'] ? '$' . number_format($data['annual_income'], 2) : 'Protected' ?> / Year</span></p>
            </div>
        </div>
        <!-- Bio Info -->
        <div class="col-md-4">
            <div class="info-card">
                <h5 class="text-primary border-bottom pb-3 mb-4 d-flex align-items-center">
                    <i class="fa-solid fa-ruler-vertical me-3"></i> Physical Data
                </h5>
                <p class="mb-3"><strong>Height Index:</strong><br><span class="text-muted"><?= htmlspecialchars($data['height']) ?: 'N/A' ?></span></p>
                <p class="mb-0"><strong>Joined Registry:</strong><br><span class="text-muted"><?= date('j M Y, H:i', strtotime($data['created_at'])) ?></span></p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Family Info -->
        <div class="col-md-6">
            <div class="info-card">
                <h5 class="text-primary border-bottom pb-2 mb-4">Family Lineage</h5>
                <div class="row">
                    <div class="col-6">
                        <p><strong>Father's Name</strong><br><span class="text-muted"><?= htmlspecialchars($data['father_name']) ?: 'Private' ?></span></p>
                    </div>
                    <div class="col-6">
                        <p><strong>Mother's Name</strong><br><span class="text-muted"><?= htmlspecialchars($data['mother_name']) ?: 'Private' ?></span></p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact Info -->
        <div class="col-md-6">
            <div class="info-card">
                <h5 class="text-primary border-bottom pb-2 mb-4">Registry Contacts</h5>
                <p class="mb-3"><i class="fa-solid fa-phone-volume me-2 text-primary"></i> <strong>Official Phone:</strong> <?= htmlspecialchars($data['phone']) ?></p>
                <p class="mb-3"><i class="fa-solid fa-envelope-open me-2 text-primary"></i> <strong>Verified Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
                <p class="mb-0"><i class="fa-solid fa-location-dot me-2 text-primary"></i> <strong>Address:</strong><br><span class="text-muted small ps-4"><?= nl2br(htmlspecialchars($data['address'])) ?></span></p>
            </div>
        </div>
    </div>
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
