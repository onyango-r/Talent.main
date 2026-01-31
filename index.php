<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="index.js" defer></script>
    <title>FOOTBALL FOR LIFE | Raduk Crispine Onyango</title>
    <meta name="description" content="Football portfolio of Raduk Crispine Onyango showcasing journey, photos and match highlights">
    <meta name="keywords" content="Football, Kenya Footballer, Centre Back, Phantom FC">
    <meta name="author" content="Raduk Crispine Onyango">
</head>
<body>
    <!-- Hero Header -->
    <header class="hero-header">
        <div class="hero-content">
            <div class="profile-container fade-in">
                <img src="Raduk.jpg" alt="" class="profile-image">
                <div class="profile-info">
                    <h1>RADUK CRISPINE ONYANGO</h1>
                    <div class="tagline">FOOTBALL IS MORE THAN A GAME, IT'S A LIFESTYLE</div>
                    <div class="welcome-text">
                        <p>Welcome to my page where you are going to see and witness how football has been my favourite game and hobby. 
                        <br>The following is my football history till date, followed by my pictures and videos.</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="nav-container">
        <ul class="nav-menu">
            <li><a href="#history"><i class="fas fa-history"></i> My Journey</a></li>
            <li><a href="#gallery"><i class="fas fa-images"></i> Photo Gallery</a></li>
            <li><a href="#videos"><i class="fas fa-video"></i> Videos</a></li>
            <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>
            <li><a href="#" id="downloadCVBtn"><i class="fas fa-download"></i> Download CV</a></li>
        </ul>
    </nav>

    <!-- History Section -->
    <section id="history" class="section">
        <div class="section-title">
            <h2>MY FOOTBALL JOURNEY</h2>
        </div>

        <li><a href="#" onclick="toggleTheme()"><i class="fas fa-moon"></i> Mode</a></li>

        
        <div class="history-content fade-in">
            
            
            <p>My name is Raduk Crispine Onyango. I started playing football at a tender age where I was a rugby player playing for Shamas Rugby Foundation led by Coach Will and his assistant Coach Eduardo.</p>
            <p>I came to realize that I had a bigger potential in football, that's where I moved from playing rugby and joined football in the year 2011.</p>
            <p>My first football team to join was called Santos led by Coach Rex. He himself saw that I had good talent in football and that football could take me very far, but he always emphasized one thing: <strong>Discipline</strong>.</p>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2011</div>
                        <h3>Santos FC</h3>
                        <p>Started my football journey under Coach Rex who mentored me for four years, emphasizing discipline as the key to success.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2015</div>
                        <h3>NACOFA</h3>
                        <p>Joined Nairobi County Football Academy (NACOFA), one of the best academies in Nairobi. Our home ground was City Stadium, sponsored by former Nairobi Governor Dr. Evans Odhiambo Kidero.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">Under 15s</div>
                        <h3>County Tournament</h3>
                        <p>Selected to play for under 15s in a county tournament. Scouted as a talented Center Back Defender and invited for training surveys.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2020</div>
                        <h3>Black Berets FC</h3>
                        <p>Joined the Administrative Police Team - Black Berets FC, playing alongside police officers, which was an unexpected but valuable experience.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">Present</div>
                        <h3>Phantom FC</h3>
                        <p>Currently playing for Phantom FC, continuing my passion for football and striving for excellence on and off the field.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Photo Gallery Section -->
    <section id="gallery" class="section" style="background:aqua;">
        <div class="section-title">
            <h2>PHOTO GALLERY</h2>
        </div>
        
        <div class="gallery-container" id="photoGallery">
            <!-- Images will be loaded here dynamically -->
        </div>
    </section>

    <!-- Videos Section -->
    <section id="videos" class="section">
        <div class="section-title">
            <h2>FOOTBALL HIGHLIGHTS</h2>
        </div>
        
        <div class="video-container fade-in">
            <div class="video-item">
                <video controls poster="https://images.unsplash.com/photo-1551958219-acbc608c6377?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80">
                    <source src="27.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="video-info">
                    <h3>Football Highlights #1</h3>
                    <p>Watch my football journey in action!</p>
                </div>
            </div>
            
            <div class="video-item">
                <video controls poster="https://images.unsplash.com/photo-1579952363873-27f1bddcd8e5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80">
                    <source src="53.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="video-info">
                    <h3>Football Highlights #2</h3>
                    <p>More highlights from my football journey!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox for Images -->
    <div id="lightbox" class="lightbox">
        <div class="lightbox-close" onclick="closeLightbox()">
            <i class="fas fa-times"></i>
        </div>
        <div class="lightbox-nav">
            <button onclick="prevImage()"><i class="fas fa-chevron-left"></i></button>
            <button onclick="nextImage()"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="lightbox-content">
            <img id="lightbox-img" class="lightbox-img" src="" alt="">
        </div>
    </div>
    

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <!-- Footer -->
    <footer id="contact">

        <form id="contactForm" style="margin-top:30px;">
  <input type="text" id="contactName" name="name" placeholder="Your Name" required style="padding:10px;width:80%;margin:10px;">
  <input type="email" id="contactEmail" name="email" placeholder="Your Email" required style="padding:10px;width:80%;margin:10px;">
  <textarea id="contactMessage" name="message" placeholder="Your Message" required style="padding:10px;width:80%;margin:10px;min-height:120px;"></textarea>
  <br>
  <button type="submit" id="submitBtn" style="padding:12px 30px;background:#ff6b00;color:white;border:none;border-radius:5px;cursor:pointer;">
    <i class="fas fa-paper-plane"></i> Send Message
  </button>
  <div id="formMessage" style="margin-top:15px;padding:10px;border-radius:5px;display:none;"></div>

  <section id="skillsSection" class="section">
  <div class="section-title"><h2>My Skills</h2></div>
  <canvas id="skillChart" style="max-width:600px; margin:auto;"></canvas>
</section>



</form>
        <div class="footer-content">
            <h2 style="color: #ff6b00; font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem;">FOOTBALL FOR LIFE</h2>
            <p style="font-size: 1.2rem; margin: 20px 0;">Football is more than a game, it's a lifestyle</p>
            
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                
            </div>
            
            <div class="contact-info">
                <p><i class="fas fa-envelope"></i> chrispineraduk25@icloud.com</p>
                <p><i class="fas fa-phone"></i> +254 716 161 422</p>
            </div>
            
            <p style="margin-top: 30px; opacity: 0.7;">&copy; @ 2025 Raduk Crispine Onyango. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-top" id="scrollTop" onclick="scrollToTop()">
        <i class="fas fa-chevron-up"></i>
    </div>

   
<div id="output"></div>

</body>
</html>
