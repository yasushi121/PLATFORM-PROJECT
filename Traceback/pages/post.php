<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Traceback | Post an Item</title>
  <link rel="stylesheet" href="../assets/styles/style.css" />
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <img src="../assets/image/whiteglass-removebg-preview.png" alt="Search Icon" />
      <h2>TRACEBACK</h2>
    </div>

    <nav>
      <input type="checkbox" class="menu-toggle" id="menu-toggle" />
      <label for="menu-toggle" class="menu-btn">☰</label>
      <ul class="nav-links">
        <li><a href="../index.php">About Us</a></li>
        <li><a href="../pages/LnF.php">Lost and Found</a></li>
        <li><a href="#" class="active">Post an Item</a></li>
        <li><a href="../pages/contact.php">Contact Us</a></li>
      </ul>
    </nav>

    <a href="../pages/logout.php" class="logout">Log Out</a>
  </header>

  <section id="post-item">
    <div class="post-box">
      <h1>Post an Item</h1>
      <p>Fill out the details below to report a lost or found item.</p>

      <form action="../pages/submission.php" enctype="multipart/form-data">
        <div class="form-group">
          <label for="itemType">Item Type</label>
          <select id="itemType" required>
            <option value="">Select item type</option>
            <option value="lost">Lost</option>
            <option value="found">Found</option>
          </select>
        </div>

        <div class="form-group">
          <label for="itemName">Item Name</label>
          <input type="text" id="itemName" placeholder="Enter item name" required />
        </div>

        <div class="form-group">
          <label for="location">Location</label>
          <input type="text" id="location" placeholder="Where was it lost/found?" required />
        </div>

        <div class="form-group">
          <label for="date">Date</label>
          <input type="date" id="date" required />
        </div>

        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" placeholder="Enter item details..." required></textarea>
        </div>

        <div class="form-group">
          <label for="photo">Upload a Photo</label>
          <input type="file" id="photo" accept="image/*" />
        </div>

       <div class="form-group">
  <label for="contact">Email or Contact Number</label>
  <input type="text" id="contact" name="contact" placeholder="Enter your email or phone number">
</div>


        <button type="submit" class="primary-button">Submit</button>
      </form>
    </div>
  </section>

  <footer>
    <p>© 2025 TRACEBACK | All Rights Reserved</p>
  </footer>
</body>
</html>
