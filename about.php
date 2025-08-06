<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Your Dream Foundation</title>

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap & Custom Stylesheet -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  

    <link rel="stylesheet" href="css/styles.css">

    <style>
        .hero-header {
            background: linear-gradient(rgba(9, 30, 62, .85), rgba(9, 30, 62, .85)), url(../images/about1.jpg) center center no-repeat;
            background-size: cover;
        }

        .bg-appointment {
            background: linear-gradient(rgba(9, 30, 62, .85), rgba(9, 30, 62, .85)), url(../images/about1.jpg) center center no-repeat;
            background-size: cover;
        }
        
              /*** programs ***/
.service-item {
    box-shadow: 0 0 45px rgba(0, 0, 0, .08);
    transition: .5s;
}

.service-item:hover {
    background: var(--primary);
    background-color: rgb(35, 80, 204);
    color: white;
}

.service-item * {
    transition: .5s;
}

.service-item:hover * {
    color: var(--light) !important;
}

.team-section {
      padding: 50px 0;
    }
    .team-member {
      text-align: center;
      margin-bottom: 30px;
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .team-member img {
      width: 100%;
      height: auto;
      border-radius: 50%;
      max-width: 200px;
    }
    .team-member h5 {
      margin-top: 20px;
      font-size: 18px;
      font-weight: bold;
    }
    .team-member .dropdown-icon {
        position: relative;
      font-size: 24px;
      cursor: pointer;
      color: #007bff;

    }
    .team-member .dropdown-content {
        position: absolute;
      display: none;
      margin-top: 15px;
      border: 2px solid black;
      z-index: 1000;
      max-width: 400px;
      left: 10px;
      top: 200px;
    }
    .team-member:hover .dropdown-content{
        display: block;
        background-color: #007bff;
        border-radius: 10px;
        padding: 5px;
        color: white;
        transform: translateY(30px);
        transition: transform 0.3s ease;
    }
    .fade-in {
      opacity: 1;
      transform: translateY(0);
    }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <div class="container-fluid bg-primary py-5 hero-header mb-5">
        <div class="row py-3">
            <div class="col-12 text-center">
                <h1 class="display-3 text-white animated zoomIn">About Us</h1>
                <a href="index.php" class="h4 text-white">Home</a>
                <i class="far fa-circle text-white px-2"></i>
                <a href="#" class="h4 text-white">About Us</a>
            </div>
        </div>
    </div>

     <!-- About Start -->
   <div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6 text-start">
                        <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.1s" src="images/shiksha.webp">
                    </div>
                    <div class="col-6 text-start">
                        <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.3s" src="images/health.avif" style="margin-top: 24%;">
                    </div>
                    <div class="col-6 text-end">
                        <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.5s" src="images/tayyari.webp">
                    </div>
                    <div class="col-6 text-end">
                        <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.7s" src="images/fly.avif">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h5 class="section-title ff-secondary text-start text-primary fw-normal">About Us</h5>
                <h2 class="mb-4">Welcome to Your Dream Foundation</h2>
                <p class="mb-4">A YourDreamFoundation, a non-profit organization dedicated to transforming lives and empowering communities. Our mission is to support underprivileged individuals by providing access to education, healthcare, and essential resources, fostering a sustainable and inclusive future. We believe in creating lasting change through collective efforts, and we focus on impactful initiatives that uplift marginalized groups. </p>
                <p class="mb-4">At YourDreamFoundation, we prioritize transparency, accountability, and the well-being of those we serve. Our dedicated team works tirelessly on various projects, including educational programs for children, healthcare camps, women empowerment initiatives, and environmental sustainability campaigns. Every contribution helps us expand our reach and touch more lives, making a real difference where it's needed the most.</p>
                <p class="mb-4">Visit our website to learn more about our work, read stories of impact, and find out how you can be a part of our mission. Every small step counts—let’s build a better tomorrow, today!</p>
                <!-- <div class="row g-4 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                            <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">300</h1>
                            <div class="ps-4">
                                <p class="mb-0">Successful</p>
                                <h6 class="text-uppercase mb-0">Events</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                            <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">5</h1>
                            <div class="ps-4">
                                <p class="mb-0">Years of </p>
                                <h6 class="text-uppercase mb-0">Experience</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary py-3 px-5 mt-2" href="about.php">Read More</a> -->
            </div>
        </div>
    </div>
</div>
<!-- About End -->
 <!-- Service Start -->
<!--<div class="container-xxl py-5">-->
<!--    <div class="container">-->
<!--        <center><h2>OUR PROGRAMS</h2></center>-->
<!--        <div class="row g-4">-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Education Sector:</h5>-->
<!--                        <p>Bridge educational disparities by providing quality learning opportunities, focusing on marginalized populations in rural and underserved areas. We aim to create an ecosystem where children, youth, and adults can access knowledge, skills, and critical thinking, essential for personal development and economic mobility. By integrating digital literacy, vocational training, and environmental education, we strive to make education the cornerstone of community transformation.-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Health Services:</h5>-->
<!--                        <p> The "Health Service" initiative of our YourDreamFoundation is dedicated to providing accessible healthcare to underprivileged communities. We focus on preventive care, early diagnosis, and treatment through health camps, mobile clinics, and partnerships with local healthcare providers. Our programs address essential areas such as maternal and child health, immunization, and disease prevention. By promoting health education and wellness, we aim to improve overall quality of life and reduce the healthcare gap in rural and underserved regions.-->
<!--</p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Women Empowerment:</h5>-->
<!--                        <p> Champion the rights and potentials of women and girls through access to education, healthcare, and economic opportunities. Our mission is to dismantle systemic barriers that prevent women from achieving their full potential, offering programs in leadership development, entrepreneurship, financial literacy, and healthcare access. We believe that empowered women lead to empowered families and communities, driving social and economic change.-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Employment and Skills Development: </h5>-->
<!--                        <p>Tackle unemployment through skill development, vocational training, and entrepreneurship programs aimed at equipping youth and adults with market-relevant skills. We focus on creating job opportunities in both traditional sectors like agriculture and tourism, as well as emerging sectors like green energy and digital technology. Our mission is to foster an environment where people can access meaningful employment and contribute to local and national economic growth.-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Sports Development and Youth Engagement:</h5>-->
<!--                        <p>Leverage the power of sports to foster unity, leadership, and personal development, particularly among youth. By investing in sports facilities, training programs, and competitive opportunities, we aim to nurture talent and build life skills such as teamwork, discipline, and perseverance. Our mission is to use sports as a tool for social integration, health promotion, and as a platform for youth empowerment, while identifying and nurturing athletic potential at the grassroots level.-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Agriculture and Sustainable Livelihoods:</h5>-->
<!--                        <p> Promote innovative agricultural practices that ensure food security, improve crop yields, and enhance farmers’ incomes while being environmentally sustainable. We support rural farmers with modern techniques, access to markets, climate-resilient crops, and training in sustainable land use and natural resource management. Our goal is to empower agricultural communities to thrive and contribute to national and global food systems.-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Rural Transformation:</h5>-->
<!--                        <p>Strengthen rural economies by fostering inclusive and sustainable infrastructure projects. Our focus is on improving access to clean water, sanitation, healthcare, education, and sustainable energy, while promoting self-reliant communities through participatory governance. We aim to close the urban-rural divide by building resilient, self-sustaining communities where people have access to essential services and opportunities.-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">-->
<!--                <div class="service-item rounded pt-3">-->
<!--                    <div class="p-4">-->
                        
<!--                        <h5>Tourism development:</h5>-->
<!--                        <p> Develop eco-friendly and community-based tourism that honors cultural heritage, environmental preservation, and local economies. By promoting sustainable tourism, we help protect biodiversity, encourage responsible travel, and provide economic opportunities to rural and indigenous communities. Our mission includes training local populations to manage tourism ventures that showcase their heritage, craft, and culture, creating pathways for economic diversification.-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!-- Service End -->
<!-- Team Start -->
     <div class="container-xxl pt-5 pb-3">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h3 class="section-title ff-secondary text-center text-black fw-normal"> <b>Mentors</b> </h3>
                
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="images/mentor1.jpg" alt="">
                        </div>
                        <h5 class="mb-0">Anshu Sharma</h5>
                        <small>Mentor</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="images/mentor2.jpg" alt="">
                        </div>
                        <h5 class="mb-0">Abhishek Kumar</h5>
                        <small>Mentor</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="images/mentor3.jpg" alt="">
                        </div>
                        <h5 class="mb-0">Jharna Sharma </h5>
                        <small>Mentor</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                  <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <div class="rounded-circle overflow-hidden m-4">
                            <img class="img-fluid" src="images/mentor4.jpg" alt="">
                        </div>
                        <h5 class="mb-0">Rajesh Tyagi</h5>
                        <small>Mentor</small>
                        <div class="d-flex justify-content-center mt-3">
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                  
            </div>
        </div>
    </div>
    
    <section class="team-section">
    <div class="container">
        <h3 class="section-title ff-secondary text-center text-black fw-normal"> <b>Management Team</b> </h3>
      <div class="row">
        <!-- Team Member 1 -->
        <div class="col-md-3">
          <div class="team-member">
            <img src="images/mentor1.jpg" alt="Team Member 1">
            <h5>John Doe</h5>
            <span class="dropdown-icon" data-toggle="collapse" data-target="#member1">+</span>
            <div id="member1" class="dropdown-content collapse">
              <p>John is a seasoned professional with a background in finance and management.</p>
            </div>
          </div>
        </div>
        
        <!-- Team Member 2 -->
        <div class="col-md-3">
          <div class="team-member">
            <img src="images/mentor2.jpg" alt="Team Member 2">
            <h5>Jane Smith</h5>
            <span class="dropdown-icon" data-toggle="collapse" data-target="#member2">+</span>
            <div id="member2" class="dropdown-content collapse">
              <p>Jane specializes in project management and is a strong advocate for education.</p>
            </div>
          </div>
        </div>

        <!-- Team Member 3 -->
        <div class="col-md-3">
          <div class="team-member">
            <img src="images/mentor3.jpg" alt="Team Member 3">
            <h5>Michael Johnson</h5>
            <span class="dropdown-icon" data-toggle="collapse" data-target="#member3">+</span>
            <div id="member3" class="dropdown-content collapse">
              <p>Michael has over 10 years of experience in the healthcare sector.</p>
            </div>
          </div>
        </div>

        <!-- Team Member 4 -->
        <div class="col-md-3">
          <div class="team-member">
            <img src="images/mentor4.jpg" alt="Team Member 4">
            <h5>Emily Davis</h5>
            <span class="dropdown-icon" data-toggle="collapse" data-target="#member4">+</span>
            <div id="member4" class="dropdown-content collapse">
              <p>Emily is passionate about women empowerment and has led multiple campaigns.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  

    <!-- Team End -->
    <!-- Full jQuery version instead of slim -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <script>
    // Apply fade-in animation to each team member
    $(document).ready(function() {
      $('.team-member').each(function(i) {
        setTimeout(function() {
          $('.team-member').eq(i).addClass('fade-in');
        }, 200 * i);  // Staggered animation
      });
    });
  </script>
    <!-- Footer -->
    <?php include 'footer.php'; ?>


