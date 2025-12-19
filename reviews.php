<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tour_guide_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = "";
$rating = "";
$comment = "";
$id = 0;
$update = false;

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    if (isset($_POST['id']) && $_POST['id'] != 0) {
        $id = $_POST['id'];
        $conn->query("UPDATE reviews SET name='$name', rating='$rating', comment='$comment' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO reviews (name, rating, comment) VALUES ('$name', '$rating', '$comment')");
    }
    header('location: index.php?page=reviews');
    exit();
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM reviews WHERE id=$id");
    header('location: index.php?page=reviews');
    exit();
}

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $result = $conn->query("SELECT * FROM reviews WHERE id=$id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $rating = $row['rating'];
        $comment = $row['comment'];
    }
}
?>

<section id="reviews">
  <div class="section-content">
    <h2>Traveler Reviews 🗣️</h2>

    <div class="review-form-container">
        <h3 class="review-form-title"><?php echo $update ? 'Edit Your Review' : 'Write a Review'; ?></h3>
        
        <form action="index.php?page=reviews" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="text" name="name" placeholder="Your Name" value="<?php echo $name; ?>" required>
            
            <select name="rating" class="review-select" required>
                <option value="" disabled <?php if(!$update) echo 'selected'; ?>>Select Rating</option>
                <option value="5" <?php if($rating==5) echo 'selected'; ?>>⭐⭐⭐⭐⭐ (5)</option>
                <option value="4" <?php if($rating==4) echo 'selected'; ?>>⭐⭐⭐⭐ (4)</option>
                <option value="3" <?php if($rating==3) echo 'selected'; ?>>⭐⭐⭐ (3)</option>
                <option value="2" <?php if($rating==2) echo 'selected'; ?>>⭐⭐ (2)</option>
                <option value="1" <?php if($rating==1) echo 'selected'; ?>>⭐ (1)</option>
            </select>
            
            <textarea name="comment" rows="3" placeholder="Tell us about your experience..." required><?php echo $comment; ?></textarea>
            
            <div class="review-form-actions">
                <?php if ($update): ?>
                    <button type="submit" name="save" class="btn">Update Review</button>
                    <a href="index.php?page=reviews" class="btn btn-cancel">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="save" class="btn">Post Review</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="reviews-grid">
      <?php 
      if ($conn) {
          $results = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");
          
          if ($results && $results->num_rows > 0) {
              while ($row = $results->fetch_assoc()): ?>
                <div class="review-card">
                    
                    <div class="review-controls">
                        <a href="index.php?page=reviews&edit=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="index.php?page=reviews&del=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this review?');">Delete</a>
                    </div>

                    <div class="review-avatar">👤</div>
                    
                    <p><?php echo str_repeat('⭐', $row['rating']); ?></p>
                    <h4 class="review-name"><?php echo htmlspecialchars($row['name']); ?></h4>
                    <p>“<?php echo htmlspecialchars($row['comment']); ?>”</p>
                    <small class="review-date"><?php echo date("M j, Y", strtotime($row['created_at'])); ?></small>
                
                </div>
              <?php endwhile; 
          } else {
              echo "<p class='no-reviews-msg'>No reviews yet. Be the first to write one!</p>";
          }
      }
      ?>
    </div>
  </div>
</section>