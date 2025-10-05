<?php
session_start();
include '../db/dbconn.php';

if (!isset($_SESSION['counselor_id'])) {
    header("Location: ../counselor/counselor_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $counselor_id = $_SESSION['counselor_id'];
    $new_password = trim($_POST['new_password']);
    
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE counselor SET password=? WHERE counselor_id=?");
    $stmt->bind_param("si", $hashed_password, $counselor_id);

    if ($stmt->execute()) {
        
        echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Password Updated!',
                text: 'Your password has been successfully changed.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = '../counselor/counselor_dashboard.php;
            });
            });
            </script>";
        
        echo "<script>setTimeout(function(){ window.location.href = '../counselor/counselor_dashboard.php'; }, 3000);</script>";

        // 🟢 Bootstrap Toast trigger variable
        $show_toast = true;

    } else {
        echo "❌ Error updating password: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Password | Guidance System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: linear-gradient(to right, #e0eb7dff, #81ffa0ff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .update-box {
      background: #9586d8ff;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(6, 65, 16, 0.76);
      padding: 35px 40px;
      width: 400px;
      animation: fadeIn 0.7s ease-in-out;
    }

    .update-box h3 {
      color: #1e3c72;
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-primary {
      background-color: #1e3c72;
      border: none;
      border-radius: 10px;
      transition: 0.3s ease;
      font-weight: 500;
    }

    .btn-primary:hover {
      background-color: #85e49dff;
      transform: scale(1.02);
    }

    .text-center a {
      text-decoration: none;
      color: #1e3c72;
      font-weight: 500;
    }

    .logo-gif {
      width: 250px;
      height: auto;
      padding-left: 70px;
      margin-bottom: 20px;
      mix-blend-mode: screen;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="update-box">
    <img src="logo.gif" alt="School Logo" class="logo-gif">
    <h3 class="text-success">Update Password</h3>

    <form method="POST">
    <div class="mb-3">
    <label for="new_password" class="form-label">New Password</label>
    <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Enter New Password" required>
    </div>

    <div class="mb-3">
    <label for="confirm_password" class="form-label">Confirm Password</label>
    <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm New Password" required>
    </div>

    <div class="d-grid">
    <button type="submit" class="btn btn-success btn-lg">Update Password</button>
    </div>
    </form>

    <div class="text-center mt-3">
    <a href="../student/student_table.php" class="text-success">← Back to Dashboard</a>
    </div>
    </div>

  <?php if (!empty($show_toast)): ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="passwordToast" class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
    <div class="toast-body">
        ✅ Password updated successfully!
    </div>
    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
    </div>
    </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const toastEl = document.getElementById('passwordToast');
      const toast = new bootstrap.Toast(toastEl);
      toast.show();
    });
  </script>
  <?php endif; ?>

</body>
</html>
