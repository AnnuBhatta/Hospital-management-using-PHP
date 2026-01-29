<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

require_role('patient', 'login.php');

// Get doctors for dropdown
$doctors = mysqli_query($conn, "SELECT * FROM doctors");

// Book appointment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = (int)($_POST['doctor_id'] ?? 0);
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date'] ?? '');
    $appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time'] ?? '');
    $symptoms = mysqli_real_escape_string($conn, $_POST['symptoms'] ?? '');
    
    // Get patient_id from user_id
    $user_id = $_SESSION['user_id'];
    $patient_query = mysqli_query($conn, "SELECT patient_id FROM patients WHERE user_id = $user_id");
    $patient_data = mysqli_fetch_assoc($patient_query);
    $patient_id = $patient_data['patient_id'] ?? null;

    if (!$patient_id) {
        $error = "Patient profile not found. Please contact support.";
    } else {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, symptoms) 
                VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$appointment_time', '$symptoms')";
    
        if (mysqli_query($conn, $sql)) {
            $success = "Appointment booked successfully!";
        } else {
            $error = "Failed to book appointment: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="form-container">
        <h2>Book Appointment</h2>
        
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Select Doctor:</label>
                <select name="doctor_id" required>
                    <option value="">-- Select Doctor --</option>
                    <?php while($doctor = mysqli_fetch_assoc($doctors)): ?>
                        <option value="<?php echo $doctor['doctor_id']; ?>">
                            Dr. <?php echo $doctor['full_name']; ?> - <?php echo $doctor['specialization']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Appointment Date:</label>
                <input type="date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Appointment Time:</label>
                <input type="time" name="appointment_time" required>
            </div>
            
            <div class="form-group">
                <label>Symptoms / Reason:</label>
                <textarea name="symptoms" placeholder="Describe your symptoms" required></textarea>
            </div>
            
            <button type="submit" class="btn">Book Appointment</button>
        </form>
    </div>
</body>
</html>
