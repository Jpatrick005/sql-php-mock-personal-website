<?php
// --- 1. DATABASE CONNECTION ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tour_guide_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- 2. HANDLE FORM SUBMISSION ---
$success_msg = "";
$error_msg = "";
$sent = false; // Flag to track if submission was successful

if (isset($_POST['send_inquiry'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $service_type = $_POST['service_type'];
    $message = $_POST['message'];
    
    // Handle conditional fields
    $package_choice = ($service_type == 'standard') ? $_POST['package_choice'] : 'N/A';
    $custom_details = ($service_type == 'custom') ? $_POST['custom_details'] : 'N/A';

    $sql = "INSERT INTO inquiries (name, email, phone, service_type, package_choice, custom_details, message) 
            VALUES ('$name', '$email', '$phone', '$service_type', '$package_choice', '$custom_details', '$message')";

    if ($conn->query($sql) === TRUE) {
        $sent = true; // Mark as sent to hide form later
        $success_msg = "Booking inquiry sent! We will confirm your schedule shortly.";
    } else {
        $error_msg = "Error: " . $conn->error;
    }
}
?>

<section id="services">
  <div class="section-content">
    
    <h2>Book Your Trip ✈️</h2>

    <?php if ($sent): ?>
        <div class="review-form-container" style="text-align: center; padding: 40px; margin-top: 20px;">
            <div style="font-size: 50px; margin-bottom: 20px;">🎉</div>
            <h3 style="color: #4CAF50; margin-bottom: 15px;">Inquiry Sent Successfully!</h3>
            <p style="color: #ccc; margin-bottom: 20px;"><?php echo $success_msg; ?></p>
            <a href="index.php?page=services" class="btn">Book Another Trip</a>
        </div>
    
    <?php else: ?>
        <p>Ready to go? Fill out the details below.</p>

        <?php if ($error_msg): ?>
            <div style="background: #F44336; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <div class="review-form-container contact-form-container" style="margin-top: 20px;"> 
            <form action="index.php?page=services" method="POST" id="bookingForm">
                
                <div class="form-row">
                    <input type="text" name="name" placeholder="Your Name" class="form-input-half" required>
                    <input type="text" name="phone" placeholder="Phone Number" class="form-input-half">
                </div>
                
                <input type="email" name="email" placeholder="Your Email Address" class="form-input-full" required>

                <label class="form-label">What are you interested in?</label>
                <select name="service_type" id="serviceType" class="review-select" onchange="toggleServiceFields()">
                    <option value="standard">Standard Tour Package</option>
                    <option value="custom">Customize My Own Itinerary</option>
                </select>

                <div id="standardOptions">
                    <select name="package_choice" class="review-select">
                        <option value="" disabled selected>Choose a Package</option>
                        <option value="Heritage Tour">Iloilo City Heritage Tour (₱1,500)</option>
                        <option value="Southern Tour">Southern Iloilo Tour (₱1,800)</option>
                        <option value="Island Hopping">Island Hopping Adventure (₱3,500)</option>
                        <option value="Nature Tour">Mountain & Nature Tour (₱2,000)</option>
                    </select>
                </div>

                <div id="customOptions" style="display: none;"> <textarea name="custom_details" rows="3" placeholder="Where do you want to go? (e.g., Garin Farm, Gigantes Islands, Food Trip...)"></textarea>
                </div>

                <textarea name="message" rows="4" placeholder="Additional notes, preferred dates, or number of pax..." required></textarea>

                <button type="submit" name="send_inquiry" class="btn btn-submit">Send Inquiry</button>
            </form>
        </div>
    <?php endif; ?>
    
  </div>
</section>

<script>
function toggleServiceFields() {
    var type = document.getElementById("serviceType").value;
    var standardBox = document.getElementById("standardOptions");
    var customBox = document.getElementById("customOptions");

    if (type === "standard") {
        standardBox.style.display = "block";
        customBox.style.display = "none";
    } else {
        standardBox.style.display = "none";
        customBox.style.display = "block";
    }
}
</script>