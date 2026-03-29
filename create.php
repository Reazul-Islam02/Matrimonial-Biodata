<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Profile Creation - Sacred Ties Registry</title>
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
            <h1 class="display-5 fw-bold section-title">New <span class="text-secondary text-primary">Registration</span></h1>
            <p class="text-muted"><i class="fa-solid fa-plus-circle me-2 text-primary"></i> Create a new profile for the matrimonial registry</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary d-flex align-items-center rounded-pill">
            <i class="fa-solid fa-chevron-left me-2"></i> Back to Dashboard
        </a>
    </div>

    <form action="store.php" method="POST" enctype="multipart/form-data" id="creationForm" class="p-4 bg-white rounded-4 shadow-sm border border-light">
        <!-- Personal Information -->
        <h4 class="mb-4 text-primary d-flex align-items-center">
            <div class="bg-primary text-white p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa-solid fa-user small"></i>
            </div>
            <span>Personal Information</span>
        </h4>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-id-card me-2"></i>Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Enter complete name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-venus-mars me-2"></i>Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="" disabled selected>Select gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-calendar-day me-2"></i>Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-heart-pulse me-2"></i>Marital Status</label>
                <input type="text" name="marital_status" class="form-control" placeholder="e.g. Single, Divorced" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-ruler-vertical me-2"></i>Height (ft/in)</label>
                <input type="text" name="height" class="form-control" placeholder="e.g. 5' 10\"">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-camera me-2"></i>Profile Photo</label>
                <div class="input-group">
                    <input type="file" name="photo" class="form-control" accept="image/*" id="photoInput">
                    <span class="input-group-text text-muted small"><i class="fa-solid fa-image"></i></span>
                </div>
                <div id="photoPreview" class="mt-2" style="display:none;"></div>
            </div>
        </div>

        <!-- Social & Professional Information -->
        <h4 class="mb-4 text-primary d-flex align-items-center">
            <div class="bg-primary text-white p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa-solid fa-briefcase small"></i>
            </div>
            <span>Social & Professional</span>
        </h4>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-pray me-2"></i>Religion</label>
                <input type="text" name="religion" class="form-control" placeholder="e.g. Hindu, Muslim" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-users me-2"></i>Caste / Sub-caste</label>
                <input type="text" name="caste" class="form-control" placeholder="Optional sub-caste info">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-graduation-cap me-2"></i>Educational Degree</label>
                <input type="text" name="education" class="form-control" placeholder="Highest educational level">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-user-tie me-2"></i>Occupation</label>
                <input type="text" name="occupation" class="form-control" placeholder="Current profession">
            </div>
            <div class="col-md-12">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-coins me-2"></i>Annual Income (USD equivalent)</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-dollar-sign"></i></span>
                    <input type="number" step="0.01" name="annual_income" class="form-control border-start-0 ps-0" placeholder="0.00">
                </div>
            </div>
        </div>

        <!-- Family & Contact Details -->
        <h4 class="mb-4 text-primary d-flex align-items-center">
            <div class="bg-primary text-white p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa-solid fa-map-location-dot small"></i>
            </div>
            <span>Family & Contact Details</span>
        </h4>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-male me-2"></i>Father's Name</label>
                <input type="text" name="father_name" class="form-control" placeholder="Paternal name">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-female me-2"></i>Mother's Name</label>
                <input type="text" name="mother_name" class="form-control" placeholder="Maternal name">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-phone me-2"></i>Contact Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="+1-XXX-XXXX-XXXX" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-envelope me-2"></i>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="primary@email.com" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fa-solid fa-home me-2"></i>Permanent Address</label>
                <textarea name="address" class="form-control" rows="3" placeholder="Complete address including country and postal code"></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 pt-4 border-top border-light mt-4">
            <a href="index.php" class="btn btn-light rounded-pill px-5 text-muted">Discard Entry</a>
            <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 shadow-lg">Complete Registration</button>
        </div>
    </form>
</div>

<footer class="text-center pb-5 text-muted small">
    <p>&copy; <?= date('Y') ?> Sacred Ties Premium Matrimonial Registry. All Rights Reserved.</p>
</footer>

<script>
    // Live image preview
    document.getElementById('photoInput').addEventListener('change', function(e) {
        const preview = document.getElementById('photoPreview');
        const file = e.target.files[0];
        if(file) {
            const reader = new FileReader();
            reader.onload = function(re) {
                preview.innerHTML = `<div class="d-flex align-items-center p-3 bg-light rounded-4 border">
                                        <img src="${re.target.result}" class="rounded-circle shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div class="ms-3 small">
                                            <p class="mb-0 fw-bold">${file.name}</p>
                                            <p class="mb-0 text-muted">${(file.size/1024).toFixed(1)} KB</p>
                                        </div>
                                     </div>`;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
