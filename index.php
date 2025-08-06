<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <!-- Favicon -->
       <link href="img/favicon.ico" rel="icon">

<!-- Google Web Fonts -->
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"> 

<!-- Icon Font Stylesheet -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <title>Your Dream Foundation</title>

    <!-- Use a single version of Bootstrap for consistency -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
     

   

    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/style2.css">
    <style>
        .programs {
            background-color: azure;
        }

        .programs .box1{
          margin-bottom:10px;
        }

        .paragraph1 p{
    font-weight: 400;
    color: black;
}

/* Remove text underline for links */
        .programs a {
            text-decoration: none;
            color:black;
        }

        /* Adjust image styles */
        .programs .serv-img img{
            float: right;
            width: 200px;
            height: 105px;
            border-top-left-radius: 50px;
            border-bottom-left-radius: 50px;
            margin-right: -10px;
        }

        .programs .serv{
            float: left;
        }
        
        .modal-open-volunteer {
            display: flex;
            justify-content: center;
            align-items: center;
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
<!--<body onload="openVolunteerModal()">-->

    <?php include 'header.php'; ?>

    <!-- Slider Section -->
    <div id="carouselExampleCaptions" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/slider1.jpg" class="d-block w-100" alt="First slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Some representative placeholder content for the first slide.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/slider2.jpg" class="d-block w-100" alt="Second slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Second slide label</h5>
                    <p>Some representative placeholder content for the second slide.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/slider1.jpg" class="d-block w-100" alt="Third slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Third slide label</h5>
                    <p>Some representative placeholder content for the third slide.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <br>
    
    <!-- Volunteer Modal -->
<!--<div class="modal fade" id="volunteerModal" tabindex="-1" aria-labelledby="volunteerModalLabel" aria-hidden="true">-->
<!--        <div class="modal-dialog modal-lg modal-open-volunteer">-->
<!--            <div class="modal-content">-->
<!--                <div class="modal-header">-->
<!--                    <h5 class="modal-title" id="volunteerModalLabel">Become a Volunteer</h5>-->
<!--                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
<!--                        <span aria-hidden="true">&times;</span>-->
<!--                    </button>-->
<!--                </div>-->
<!--                <form id="volunteerForm" method="post" action="volunteer.php">-->
<!--                    <div class="modal-body">-->
<!--                        <div class="form-group">-->
<!--                            <label for="name">Name</label>-->
<!--                            <input type="text" class="form-control" id="name" name="name" required>-->
<!--                        </div>-->
<!--                        <div class="form-group">-->
<!--                            <label for="email">Email</label>-->
<!--                            <input type="email" class="form-control" id="email" name="email" >-->
<!--                        </div>-->
<!--                        <div class="form-group">-->
<!--                            <label for="phone">Phone</label>-->
<!--                            <input type="text" class="form-control" id="phone" name="phone" required>-->
<!--                        </div>-->

                        <!-- Address Section -->
<!--                        <div class="form-group">-->
<!--                            <label for="address">Address</label>-->
<!--                            <input type="text" class="form-control" id="address" name="address" required>-->
<!--                        </div>-->
                        
<!--                        <div class="form-group">-->
<!--                            <label for="skills">Profession</label>-->
<!--                            <input type="text" class="form-control" id="skills" name="skills" required>-->
<!--                        </div>-->
<!--                        <div class="form-group">-->
<!--                            <label for="message">Why do you want to volunteer?</label>-->
<!--                            <textarea class="form-control" id="message" name="message" rows="3" required></textarea>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="modal-footer">-->
<!--                        <button type="submit" class="btn btn-primary">Submit</button>-->
<!--                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
<!--                    </div>-->
<!--                </form>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->

<!--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
<!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>-->
<!--    <script>-->
<!--        function openVolunteerModal() {-->
<!--            $('#volunteerModal').modal('show');-->
<!--        }-->
<!--    </script>-->
    <!-- Text Section -->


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
                </div> -->
                <a class="btn btn-primary py-3 px-5 mt-2" href="about.php">Read More</a> 
            </div>
        </div>
    </div>
</div>
<!-- About End -->
<!-- Text Section -->

    <div class="container text-center paragraph1">
    <h2 class="text-center">OUR MISSION</h2>
        <p>
            An NGO (Non-Governmental Organization) website serves as a crucial platform for advocating causes, raising awareness, and mobilizing resources for social impact. The design should focus on clear communication of the NGO’s mission, values, and projects. A compelling homepage should introduce the organization, providing a concise summary of its goals and the communities it serves.
        </p>
        <P>Including donation buttons and secure payment options is essential for driving financial support. Social media integration will expand reach and facilitate advocacy efforts. The overall design should be user-friendly, mobile-responsive, and accessible to a global audience, with compelling visuals and testimonials to build trust and credibility.</P>
        <a href="about.php">Read More</a>
    </div>

    <!-- Programs Section -->
    <section class="programs py-5">
        <div class="container text-left">
            <h2 class="text-center">OUR PROGRAMS</h2>
            <div class="row">
                <div class="col-md-6 box1">
                    <a href="education-sector.php">
                        <div class="serv">
                            <h3>Education Sector</h3>
                            <p>We provide quality education <br> to underprivileged children.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-edu.jpg" alt="">
                        </div>
                    </a>
                </div>
                <div class="col-md-6 box2">
                    <a href="health-sector.php">
                        <div class="serv">
                            <h3>Health Services</h3>
                            <p>Healthcare facilities for remote <br> and underserved areas.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-hlt.jpg" alt="">
                        </div>
                    </a>
                </div>
                <div class="col-md-6 box3">
                    <a href="women-empowerment.php">
                        <div class="serv">
                            <h3>Women Empowerment</h3>
                            <p>Supporting women through <br> vocational training and <br> awareness programs.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-env.jpg" alt="">
                        </div>
                    </a>
                </div>
                <div class="col-md-6 box4">
                    <a href="Employment-generation.php">
                        <div class="serv">
                            <h3>Employment Generation</h3>
                            <p>Generating jobs and income <br>opportunities for the <br> underprivileged.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-eml.jpg" alt="">
                        </div>
                    </a>
                </div>
                <div class="col-md-6 box5">
                    <a href="sports-sector.php">
                        <div class="serv">
                             <h3>Sports Sector</h3>
                            <p>Promoting sports and healthy <br> lifestyles in rural areas.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-spt.jpg" alt="">
                        </div>
                    </a>
                </div>
                <div class="col-md-6 box6">
                    <a href="agriculture.php">
                        <div class="serv">
                            <h3>Agriculture Sector</h3>
                            <p>Improving agricultural <br> practices to boost <br> rural income.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-agr.jpg" alt="">
                        </div>
                    </a>
                </div>
                <div class="col-md-6 box7">
                    <a href="Rular-transformation.php">
                        <div class="serv">
                            <h3>Rural Transformation</h3>
                            <p>Initiatives aimed at <br> transforming rural communities.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-rlr.jpg" alt="">
                        </div>
                    </a>
                </div>
                <div class="col-md-6 box8" >
                    <a href="tourism-development.php">
                        <div class="serv">
                            <h3>Tourism Development</h3>
                            <p>Initiatives aimed at transforming <br> rural communities.</p>
                        </div>
                        <div class="serv-img">
                            <img src="images/pro-trg2.jpg" alt="">
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Programs Section -->
    <section class="goals py-5">
        <div class="container text-center">
            <h4 class="text-center"><b>TOWARDS ACHIEVING</b></h4>
            <h2 class="text-center"><b>SUSTAINABLE DEVELOPMENT GOALS</b></h2>
            <div class="row" >
                <div class="col-md-2">
                    <img src="images/heath.png" alt="aims">
                </div>
                <div class="col-md-2">
                    <img src="images/education.png" alt="aims">
                </div>
                <div class="col-md-2">
                    <img src="images/gender.png" alt="aims">
                </div>
                <div class="col-md-2">
                    <img src="images/work.png" alt="aims">
                </div>
                <div class="col-md-2">
                    <img src="images/reduced.png" alt="aims">
                </div>
                <div class="col-md-2">
                    <img src="images/partnerships.png" alt="aims">
                </div>
            </div>
        </div>
    </section>

<section class="pt-4 story">
<h2 class="text-center"><b>STORIES IN MOTION</b></h2>
        <!-- Video Section -->

    <div class="container-xxl py-2 px-0 position-relative">
    
        <button class="scroll-btn scroll-left" onclick="scrollVideos(-200)">&#9664;</button>
        <div class="video-scroll-wrapper">
            <div class="video-scroll d-flex">          
            <!-- Repeated video button structure -->
            <div class="col-4 mb-1 video2">
                <div class="video position-relative">
                    <img src="https://kahaar.org/wp-content/uploads/2022/07/SCH_7123.jpg" alt="Video Thumbnail" class="img-fluid" width="200px">
                    <button type="button" class="btn-play position-absolute top-50 start-50 translate-middle" data-bs-toggle="modal" data-src="https://youtu.be/5HIiLVR47LU?si=zz5WfbDI_sSlIBnh" data-bs-target="#videoModal">
                        <i class="bi bi-play-circle-fill text-white" style="font-size: 4rem;"></i>
                        
                    </button>
                </div>
            </div>
            <div class="col-4 mb-1">
                <div class="video position-relative">
                    <img src="https://kahaar.org/wp-content/uploads/2022/07/SCH_7123.jpg" alt="Video Thumbnail" class="img-fluid" width="200px">
                    <button type="button" class="btn-play position-absolute top-50 start-50 translate-middle" data-bs-toggle="modal" data-src="https://youtu.be/R_InO9bxuwU?si=iJZZeoBqWkkSFovF" data-bs-target="#videoModal">
                        <i class="bi bi-play-circle-fill text-white" style="font-size: 4rem;"></i>
                    </button>
                </div>
            </div>
            <div class="col-4 mb-1">
                <div class="video position-relative">
                    <img src="https://kahaar.org/wp-content/uploads/2022/07/SCH_7123.jpg" alt="Video Thumbnail" class="img-fluid" width="200px">
                    <button type="button" class="btn-play position-absolute top-50 start-50 translate-middle" data-bs-toggle="modal" data-src="https://youtu.be/jmBxmsNVZbw?si=K9T_I_dq5Q7XmM-A" data-bs-target="#videoModal">
                        <i class="bi bi-play-circle-fill text-white" style="font-size: 4rem;"></i>
                    </button>
                </div>
            </div>
            <div class="col-4 mb-1">
                <div class="video position-relative">
                    <img src="https://kahaar.org/wp-content/uploads/2022/07/SCH_7123.jpg" alt="Video Thumbnail" class="img-fluid" width="200px">
                    <button type="button" class="btn-play position-absolute top-50 start-50 translate-middle" data-bs-toggle="modal" data-src="https://youtube.com/shorts/J23kURhkus8?si=6UhdoTSexyezYq-c" data-bs-target="#videoModal">
                        <i class="bi bi-play-circle-fill text-white" style="font-size: 4rem;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <button class="scroll-btn scroll-right" onclick="scrollVideos(200)">&#9654;</button>
</div>

    <!-- Video Modal -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="ratio ratio-16x9">
                        <iframe class="embed-responsive-item" src="" id="video" allowscriptaccess="always" allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </section>
    
    <!-- this is campaigns section -->
    <section id="campaigns" class="my-5">
        <h3 class="text-center mb-4"><b>SUPPORT A CAUSE</b></h3>
    <div class="container">
      <div class="row">
        
        <!-- Card 1 -->
        <div class="col-md-3 mb-2">
          <div class="card">
            <div class="card-box">
              <img src="images/tayyari.webp" class="card-img-top" alt="...">
              <div class="middle">
                <div class="text">Tayyari Kal Ki</div>
              </div>
            </div>
            <div class="card-body">
              <h5 class="card-title">Tayyari Kal Ki</h5>
              <p class="card-text">Tayyari Kal Ki focuses on skill development for young individuals to prepare them for future job opportunities. By fostering practical skills, we aim to empower youth to take charge of their career paths and thrive in the modern world.</p>
            </div>
          </div>
        </div>
        <!--card2-->
        <div class="col-md-3 mb-2">
          <div class="card">
            <div class="card-box">
              <img src="images/shiksha.webp" class="card-img-top" alt="...">
              <div class="middle">
                <div class="text">Shiksha Na Ruke</div>
              </div>
            </div>
            <div class="card-body">
              <h5 class="card-title">Shiksha Na Ruke</h5>
              <p class="card-text">This campaign ensures that no child’s education is interrupted due to unforeseen circumstances. By providing resources, support, and guidance, we aim to bridge the educational gap for underprivileged students and encourage continuous learning for a brighter future.</p>
            </div>
          </div>
        </div>
        <!-- Card 3 -->
        <div class="col-md-3 mb-2">
          <div class="card">
            <div class="card-box">
              <img src="images/health.avif" class="card-img-top" alt="...">
              <div class="middle">
                <div class="text">Health Cannot Wait</div>
              </div>
            </div>
            <div class="card-body">
              <h5 class="card-title">Health Cannot Wait</h5>
              <p class="card-text">Our Health Cannot Wait campaign focuses on providing urgent healthcare services to marginalized communities. We ensure timely access to medical care and promote preventive health practices to save lives and improve community well-being.</p>
            </div>
          </div>
        </div>
        
        <!-- Card 4 -->
        <div class="col-md-3 mb-2">
          <div class="card">
            <div class="card-box">
              <img src="images/fly.avif" class="card-img-top" alt="...">
              <div class="middle">
                <div class="text">She Can Fly</div>
              </div>
            </div>
            <div class="card-body">
              <h5 class="card-title">She Can Fly</h5>
              <p class="card-text">She Can Fly is our initiative focused on empowering girls and young women through education, mentorship, and skills development. We believe in breaking barriers and providing them the wings to soar and achieve their dreams.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<style>
    .card-box {
      position: relative;
      width: 100%;
    }

    .card-img-top {
      width: 100%;
      height: 200px; /* You can adjust this value based on your preferred height */
      object-fit: cover; /* This ensures the image covers the card without stretching */
    }

    .middle {
      transition: .5s ease;
      opacity: 0;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      -ms-transform: translate(-50%, -50%);
    }

    .card-box:hover .card-img-top {
      opacity: 0.3;
    }

    .card-box:hover .middle {
      opacity: 1;
    }

    .text {
      background-color: #4CAF50;
      color: white;
      font-size: 16px;
      padding: 16px 32px;
    }
</style>

  <!-- Team Start -->
     <div class="container-xxl pt-5 pb-3">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h3 class="section-title ff-secondary text-center text-primary fw-normal"><b>Mentors</b> </h3>
                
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
    <!-- Team End -->
    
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




<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
  <!-- Full jQuery version instead of slim -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


    <!-- Custom Script to load video in modal -->
    <script>
        // Function to scroll the videos
    function scrollVideos(amount) {
        const videoScrollWrapper = document.querySelector('.video-scroll-wrapper');
        videoScrollWrapper.scrollBy({
            left: amount,
            behavior: 'smooth' // Smooth scroll
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var videoModal = document.getElementById('videoModal');
        var videoSrc;

        // When the modal is shown
        videoModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; // Button that triggered the modal
            videoSrc = button.getAttribute('data-src'); // Get video URL
            var video = videoModal.querySelector('#video');
            video.setAttribute('src', videoSrc + '?autoplay=1'); // Autoplay when opened
        });

        // When the modal is hidden
        videoModal.addEventListener('hide.bs.modal', function () {
            var video = videoModal.querySelector('#video');
            video.setAttribute('src', ''); // Stop video on close
        });
    });
    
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

  
