<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">
        <img src="images/logo.png" alt="Your Dream Foundation Logo" width="100px" style="margin-right: -20px; margin-left:-25px">
        <h4 style="float:right; margin-top:20px;" ><span style="color: rgb(255, 89, 0);">Your Dream</span><br>
        <span style="color:Green;"> Foundation</span></h4>
    </a>
    <button style="margin-right:10px;" class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto text-center">
            <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="about.php">About Us</a>
            </li>
            
            <!-- Dropdown for What We Do Section -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    What We Do
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="education-sector.php">Education Sector</a></li>
                    <li><a class="dropdown-item" href="health-sector.php">Health Sector</a></li>
                    <li><a class="dropdown-item" href="employment-generation.php">Employment Generation</a></li>
                    <li><a class="dropdown-item" href="sports-sector.php">Sports Sector</a></li>
                    <li><a class="dropdown-item" href="agriculture.php">Agriculture Sector</a></li>
                    <li><a class="dropdown-item" href="Rular-transformation.php">Rural Transformation</a></li>
                    <li><a class="dropdown-item" href="women-empowerment.php">Women Empowerment</a></li>
                    <li><a class="dropdown-item" href="tourism-development.php">Tourism development</a></li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="campaigns.php">Campaigns</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact Us</a>
            </li>
            <!--<li class="nav-itme">-->
                
            <!--</li>-->
        </ul>
    </div>
</nav>
<button type="button" id="btn-volunteer-form" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#volunteerFormModal">
      Become a Volunteer
    </button>
 <!-- Volunteer Form Modal -->
  <div class="modal fade" id="volunteerFormModal" tabindex="-1" aria-labelledby="volunteerFormLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="volunteerFormLabel">Become a Volunteer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="volunteerForm" method="POST" action="submit_volunteer.php">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="mb-3">
              <label for="address" class="form-label">Address</label>
              <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="mb-3">
              <label for="skills" class="form-label">Profession</label>
              <input type="text" class="form-control" id="skills" name="skills">
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Why do you want to volunteer?</label>
              <textarea class="form-control" id="message" name="message" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>

<!-- WhatsApp Icon -->
<a href="https://wa.me/+919304703651" class="whatsapp-icon" target="_blank" id="whatsappIcon">
    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/WhatsApp_icon.png" alt="WhatsApp Icon">
</a>

