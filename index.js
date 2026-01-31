 
        // List of all your images
        const imageFiles = [
             
            '61.JPG','24.JPG', '26.JPG', '28.JPG', '29.JPG', '30.JPG', 
            '31.JPG', '32.JPG',  'Onyango.JPG',  
            '37.JPG', '38.JPG', '39.JPG','8.JPG','9.JPG','40.JPG','31.JPG','23.JPG','17.JPG','16.JPG','13.JPG','9.JPG','56.JPG','57.JPG','58.JPG','59.JPG','60.JPG',
        ];

        // Current image index for lightbox
        let currentImageIndex = 0;
        let images = [];

        // Load gallery images

        function filterImages(type) {
  document.querySelectorAll('.gallery-item').forEach(item => {
    item.style.display = 'block'; 
  });
}

        function loadGallery() {
            const gallery = document.getElementById('photoGallery');
            
            imageFiles.forEach((filename, index) => {
                const galleryItem = document.createElement('div');
                galleryItem.className = 'gallery-item fade-in';
                galleryItem.style.animationDelay = `${index * 0.05}s`;
                
                const img = document.createElement('img');
                img.src = filename;
                img.alt = `Football moment ${index + 1}`;
                img.loading = 'lazy';
                
                const overlay = document.createElement('div');
                overlay.className = 'gallery-overlay';
                overlay.innerHTML = `<p>Football Moment ${index + 1}</p>`;
                
                galleryItem.appendChild(img);
                galleryItem.appendChild(overlay);
                
                // Add click event to open lightbox
                galleryItem.addEventListener('click', () => {
                    openLightbox(index);
                });
                
                gallery.appendChild(galleryItem);
                images.push(img);
            });
        }

        // Lightbox functions
        function openLightbox(index) {
            currentImageIndex = index;
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            
            lightboxImg.src = images[currentImageIndex].src;
            lightbox.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function nextImage() {
            currentImageIndex = (currentImageIndex + 1) % images.length;
            document.getElementById('lightbox-img').src = images[currentImageIndex].src;
        }

        function prevImage() {
            currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            document.getElementById('lightbox-img').src = images[currentImageIndex].src;
        }

        // Scroll to top functionality
        const scrollTopBtn = document.getElementById('scrollTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollTopBtn.style.display = 'flex';
            } else {
                scrollTopBtn.style.display = 'none';
            }
        });

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
     }); 

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', () => {
            loadGallery();
            
            // Close lightbox when clicking outside image
            document.getElementById('lightbox').addEventListener('click', (e) => {
                if (e.target.id === 'lightbox') {
                    closeLightbox();
                }
            });
            
            // Keyboard navigation for lightbox
            document.addEventListener('keydown', (e) => {
                const lightbox = document.getElementById('lightbox');
                if (lightbox.style.display === 'flex') {
                    if (e.key === 'Escape') closeLightbox();
                    if (e.key === 'ArrowRight') nextImage();
                    if (e.key === 'ArrowLeft') prevImage();
                }
            });
        });

        // Add fade-in animation to elements when scrolling
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.section').forEach(section => {
            observer.observe(section);
        });
        // Get base path for API calls
        function getBasePath() {
            const path = window.location.pathname;
            const directory = path.substring(0, path.lastIndexOf('/'));
            return directory || '';
        }

        // Contact form submission
        document.getElementById('contactForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const formMessage = document.getElementById('formMessage');
            const name = document.getElementById('contactName').value;
            const email = document.getElementById('contactEmail').value;
            const message = document.getElementById('contactMessage').value;
            
            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            
            try {
                const basePath = getBasePath();
                const response = await fetch(basePath + '/backend/api/contact.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ name, email, message })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    formMessage.style.display = 'block';
                    formMessage.style.background = '#d4edda';
                    formMessage.style.color = '#155724';
                    formMessage.style.border = '1px solid #c3e6cb';
                    formMessage.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                    this.reset();
                } else {
                    formMessage.style.display = 'block';
                    formMessage.style.background = '#f8d7da';
                    formMessage.style.color = '#721c24';
                    formMessage.style.border = '1px solid #f5c6cb';
                    formMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + data.message;
                }
            } catch (error) {
                console.error('Contact form error:', error);
                formMessage.style.display = 'block';
                formMessage.style.background = '#f8d7da';
                formMessage.style.color = '#721c24';
                formMessage.style.border = '1px solid #f5c6cb';
                formMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> An error occurred. Please try again later.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
            }
        });
function toggleTheme() {
  document.body.classList.toggle('dark-mode');
}

// CV Download functionality
document.getElementById('downloadCVBtn')?.addEventListener('click', async function(e) {
    e.preventDefault();
    
    try {
        const basePath = getBasePath();
        // First check if CV exists
        const infoResponse = await fetch(basePath + '/backend/api/get-cv-info.php');
        const infoData = await infoResponse.json();
        
        if (infoData.success) {
            // Download the CV
            window.location.href = basePath + '/backend/api/download-cv.php';
        } else {
            alert('CV is not available at the moment. Please try again later.');
        }
    } catch (error) {
        console.error('Error downloading CV:', error);
        alert('An error occurred while downloading the CV. Please try again later.');
    }
});

const ctx = document.getElementById('skillChart').getContext('2d');
new Chart(ctx, {
  type: 'radar',
  data: {
    labels: ['Defending','Passing','Speed','Stamina','Technique','Vision'],
    datasets: [{
      label: 'Skill Level',
      data: [88,85,90,87,84,82],
      backgroundColor: 'rgba(255,107,0,0.3)',
      borderColor: '#ff6b00',
      pointBackgroundColor: '#1e3799'
    }]
  },
  options: {
    scales: {
      r: { suggestedMin: 0, suggestedMax: 100 }
    }
  }
});
