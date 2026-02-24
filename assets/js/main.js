/* =========================================
   MODERN REAL ESTATE THEME - JAVASCRIPT
   ========================================= */

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function () {

  // ========== Header Scroll Effect ==========
  const header = document.querySelector('.header');

  function handleScroll() {
    if (!header) {
      return;
    }

    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }

  if (header) {
    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Check on load
  }

  // ========== Homepage Hero Video Optimization ==========
  const heroVideo = document.querySelector('.m3m-hero-video');
  if (heroVideo) {
    heroVideo.muted = true;
    heroVideo.setAttribute('muted', '');
    heroVideo.preload = 'auto';
    heroVideo.load();

    const playPromise = heroVideo.play();
    if (playPromise && typeof playPromise.catch === 'function') {
      playPromise.catch(() => {
        // Keep poster/background fallback if autoplay is blocked.
      });
    }
  }

  // ========== Homepage Filter Custom Dropdowns ==========
  const filterDropdowns = document.querySelectorAll('[data-filter-dropdown]');

  function closeAllFilterDropdowns() {
    filterDropdowns.forEach((dropdown) => {
      dropdown.classList.remove('is-open');
      const trigger = dropdown.querySelector('[data-filter-trigger]');
      if (trigger) {
        trigger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  if (filterDropdowns.length) {
    filterDropdowns.forEach((dropdown) => {
      const trigger = dropdown.querySelector('[data-filter-trigger]');
      const hiddenInput = dropdown.querySelector('input[type="hidden"]');
      const label = dropdown.querySelector('[data-filter-label]');
      const options = dropdown.querySelectorAll('.m3m-filter-option');

      if (!trigger || !hiddenInput || !label || !options.length) {
        return;
      }

      trigger.addEventListener('click', function (event) {
        event.preventDefault();
        const isOpen = dropdown.classList.contains('is-open');
        closeAllFilterDropdowns();
        if (!isOpen) {
          dropdown.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });

      options.forEach((option) => {
        option.addEventListener('click', function (event) {
          event.preventDefault();
          const value = option.getAttribute('data-value') || '';
          hiddenInput.value = value;
          label.textContent = option.textContent.trim();

          options.forEach((item) => item.classList.remove('is-active'));
          option.classList.add('is-active');

          dropdown.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
        });
      });
    });

    document.addEventListener('click', function (event) {
      if (!event.target.closest('[data-filter-dropdown]')) {
        closeAllFilterDropdowns();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeAllFilterDropdowns();
      }
    });
  }

  // ========== Mobile Navigation Toggle ==========
  const mobileToggle = document.querySelector('.mobile-toggle');
  const navMenu = document.querySelector('.nav-menu');

  if (mobileToggle && navMenu) {
    const closeMobileMenu = () => {
      navMenu.classList.remove('active');
      mobileToggle.classList.remove('active');
      mobileToggle.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('estate-mobile-nav-open');
    };

    mobileToggle.addEventListener('click', function () {
      navMenu.classList.toggle('active');
      this.classList.toggle('active');
      const isExpanded = this.classList.contains('active');
      this.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
      document.body.classList.toggle('estate-mobile-nav-open', isExpanded);
    });

    document.addEventListener('click', function (event) {
      if (!navMenu.classList.contains('active')) {
        return;
      }
      if (!event.target.closest('.mobile-toggle') && !event.target.closest('.nav-menu')) {
        closeMobileMenu();
      }
    });

    navMenu.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 1120) {
          closeMobileMenu();
        }
      });
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 1120) {
        closeMobileMenu();
      }
    });
  }

  // ========== Search Tabs ==========
  const searchTabs = document.querySelectorAll('.search-tab');

  searchTabs.forEach(tab => {
    tab.addEventListener('click', function () {
      searchTabs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // ========== Property Favorite Toggle ==========
  const favoriteButtons = document.querySelectorAll('.property-favorite');

  favoriteButtons.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      this.classList.toggle('active');
      const icon = this.querySelector('i');
      if (icon) {
        icon.classList.toggle('fas');
        icon.classList.toggle('far');
      }
    });
  });

  // ========== FAQ Accordion ==========
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');

    if (!question) {
      return;
    }

    question.addEventListener('click', function () {
      const isActive = item.classList.contains('active');

      // Close all items
      faqItems.forEach(i => i.classList.remove('active'));

      // Open clicked item if it wasn't active
      if (!isActive) {
        item.classList.add('active');
      }
    });
  });

  // ========== Scroll Animations ==========
  const animateElements = document.querySelectorAll('.animate-on-scroll');

  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  if ('IntersectionObserver' in window && animateElements.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animated');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    animateElements.forEach(el => observer.observe(el));
  } else {
    animateElements.forEach(el => el.classList.add('animated'));
  }

  // ========== Counter Animation ==========
  const counters = document.querySelectorAll('.stats-number');

  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-count'), 10);
    if (!Number.isFinite(target) || target <= 0) {
      return;
    }
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;

    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        el.textContent = target.toLocaleString() + (el.getAttribute('data-suffix') || '');
        clearInterval(timer);
      } else {
        el.textContent = Math.floor(current).toLocaleString() + (el.getAttribute('data-suffix') || '');
      }
    }, 16);
  }

  if ('IntersectionObserver' in window && counters.length) {
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));
  }

  // ========== Smooth Scroll for Anchor Links ==========
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;

      const targetElement = document.querySelector(targetId);
      if (targetElement) {
        e.preventDefault();
        targetElement.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });

  // ========== Property Gallery (for property.html) ==========
  const galleryMain = document.querySelector('.gallery-main img');
  const galleryThumbs = document.querySelectorAll('.gallery-thumb');

  galleryThumbs.forEach(thumb => {
    const thumbImg = thumb.querySelector('img');
    if (!thumbImg) {
      return;
    }

    thumb.addEventListener('click', function () {
      const newSrc = thumbImg.src;
      if (galleryMain) {
        galleryMain.src = newSrc;
        galleryMain.setAttribute('srcset', '');
      }
      galleryThumbs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // ========== Form Validation ==========
  const contactForm = document.querySelector('.contact-form');

  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();

      // Basic validation
      const inputs = this.querySelectorAll('[required]');
      let isValid = true;

      inputs.forEach(input => {
        if (!input.value.trim()) {
          isValid = false;
          input.classList.add('error');
        } else {
          input.classList.remove('error');
        }
      });

      if (isValid) {
        // Show success message
        showNotification('Message sent successfully!', 'success');
        this.reset();
      } else {
        showNotification('Please fill in all required fields.', 'error');
      }
    });
  }

  // ========== Notification System ==========
  function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
      <span>${message}</span>
      <button class="notification-close">&times;</button>
    `;

    document.body.appendChild(notification);

    // Trigger animation
    setTimeout(() => notification.classList.add('show'), 10);

    // Close button
    notification.querySelector('.notification-close').addEventListener('click', () => {
      notification.classList.remove('show');
      setTimeout(() => notification.remove(), 300);
    });

    // Auto close after 5 seconds
    setTimeout(() => {
      if (notification.parentNode) {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
      }
    }, 5000);
  }

  // ========== Newsletter Form ==========
  const newsletterForm = document.querySelector('.newsletter-form');

  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const email = this.querySelector('input[type="email"]').value;

      if (email) {
        showNotification('Thank you for subscribing!', 'success');
        this.reset();
      }
    });
  }

  // ========== Enquiry Modal ==========
  const enquiryModal = document.getElementById('estate-enquiry-modal');
  const enquiryForm = document.getElementById('estate-enquiry-modal-form');
  const enquiryProject = document.getElementById('estate-enquiry-project');

  function openEnquiryModal(projectTitle = '') {
    if (!enquiryModal) return;
    enquiryModal.hidden = false;
    document.body.classList.add('estate-modal-open');
    if (enquiryProject) {
      enquiryProject.value = projectTitle || 'General Enquiry';
    }
  }

  function closeEnquiryModal() {
    if (!enquiryModal) return;
    enquiryModal.hidden = true;
    document.body.classList.remove('estate-modal-open');
  }

  if (enquiryModal) {
    document.addEventListener('click', function (event) {
      const trigger = event.target.closest('.m3m-open-enquiry-modal');
      if (trigger) {
        event.preventDefault();
        const projectTitle = trigger.getAttribute('data-property-title') || '';
        openEnquiryModal(projectTitle);
        return;
      }

      const closeTrigger = event.target.closest('[data-modal-close="true"]');
      if (closeTrigger) {
        event.preventDefault();
        closeEnquiryModal();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !enquiryModal.hidden) {
        closeEnquiryModal();
      }
    });
  }

  if (enquiryForm) {
    enquiryForm.addEventListener('submit', async function (event) {
      event.preventDefault();

      const submitButton = this.querySelector('button[type="submit"]');
      const formData = new FormData(this);
      formData.append('action', 'estate_submit_enquiry');
      const ajaxNonce = (typeof estateTheme !== 'undefined' && estateTheme.nonce) ? estateTheme.nonce : '';
      const ajaxUrl = (typeof estateTheme !== 'undefined' && estateTheme.ajaxUrl) ? estateTheme.ajaxUrl : '';
      formData.append('nonce', ajaxNonce);

      if (submitButton) {
        submitButton.disabled = true;
      }

      try {
        const response = await fetch(ajaxUrl, {
          method: 'POST',
          body: formData
        });
        const result = await response.json();

        if (result && result.success) {
          const successMessage = result.data && result.data.message ? result.data.message : 'Enquiry submitted successfully.';
          showNotification(successMessage, 'success');
          this.reset();
          if (enquiryProject) {
            enquiryProject.value = 'General Enquiry';
          }
          closeEnquiryModal();
        } else {
          const errorMessage = result && result.data && result.data.message ? result.data.message : 'Unable to submit enquiry.';
          showNotification(errorMessage, 'error');
        }
      } catch (error) {
        showNotification('Unable to submit enquiry right now.', 'error');
      } finally {
        if (submitButton) {
          submitButton.disabled = false;
        }
      }
    });
  }

  // ========== Testimonial Slider (Optional Enhancement) ==========
  let currentTestimonial = 0;
  const testimonials = document.querySelectorAll('.testimonial-card');

  function showTestimonial(index) {
    testimonials.forEach((t, i) => {
      t.style.opacity = i === index ? '1' : '0.5';
      t.style.transform = i === index ? 'scale(1)' : 'scale(0.95)';
    });
  }

  // ========== Lazy Loading Images ==========
  const lazyImages = document.querySelectorAll('img[data-src]');

  if ('IntersectionObserver' in window && lazyImages.length) {
    const imageObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.removeAttribute('data-src');
          imageObserver.unobserve(img);
        }
      });
    });

    lazyImages.forEach(img => imageObserver.observe(img));
  } else {
    lazyImages.forEach(img => {
      img.src = img.dataset.src;
      img.removeAttribute('data-src');
    });
  }

  // Add styles dynamically
  const style = document.createElement('style');
  style.textContent = `
    .notification {
      position: fixed;
      top: 100px;
      right: 30px;
      padding: 15px 25px;
      background: var(--primary-dark, #0a1628);
      border: 1px solid var(--card-border, rgba(255,255,255,0.1));
      border-radius: 10px;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 15px;
      z-index: 10000;
      transform: translateX(120%);
      transition: transform 0.3s ease;
    }
    
    .notification.show {
      transform: translateX(0);
    }
    
    .notification-success {
      border-left: 3px solid #4caf50;
    }
    
    .notification-error {
      border-left: 3px solid #f44336;
    }
    
    .notification-close {
      background: none;
      border: none;
      color: #fff;
      font-size: 20px;
      cursor: pointer;
      opacity: 0.7;
    }
    
    .notification-close:hover {
      opacity: 1;
    }
    
    .nav-menu.active {
      display: block !important;
    }
    
    .mobile-toggle.active span:nth-child(1) {
      transform: rotate(45deg) translate(5px, 5px);
    }
    
    .mobile-toggle.active span:nth-child(2) {
      opacity: 0;
    }
    
    .mobile-toggle.active span:nth-child(3) {
      transform: rotate(-45deg) translate(5px, -5px);
    }
    
    .form-control.error {
      border-color: #f44336;
    }
    
    .property-favorite.active {
      background: var(--accent-gold, #2962FF);
      color: var(--primary-dark, #0a1628);
    }
  `;
  document.head.appendChild(style);

  // ========== Photo Deck Navigation ==========
  const photoDecks = document.querySelectorAll('.photo-deck');

  photoDecks.forEach(deck => {
    const items = deck.querySelectorAll('.photo-deck-item');
    const dots = deck.querySelectorAll('.deck-dot');
    const prevBtn = deck.querySelector('.photo-deck-prev');
    const nextBtn = deck.querySelector('.photo-deck-next');
    let currentIndex = 0;

    function showSlide(index) {
      // Handle wrap-around
      if (index >= items.length) index = 0;
      if (index < 0) index = items.length - 1;

      currentIndex = index;

      // Update items
      items.forEach((item, i) => {
        item.classList.toggle('active', i === currentIndex);
      });

      // Update dots
      dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentIndex);
      });
    }

    // Navigation buttons
    if (prevBtn) {
      prevBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        showSlide(currentIndex - 1);
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        showSlide(currentIndex + 1);
      });
    }

    // Dot navigation
    dots.forEach((dot, i) => {
      dot.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        showSlide(i);
      });
    });

    // Touch swipe support
    let touchStartX = 0;
    let touchEndX = 0;

    deck.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    deck.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      handleSwipe();
    }, { passive: true });

    function handleSwipe() {
      const threshold = 50;
      const diff = touchStartX - touchEndX;

      if (Math.abs(diff) > threshold) {
        if (diff > 0) {
          showSlide(currentIndex + 1); // Swipe left
        } else {
          showSlide(currentIndex - 1); // Swipe right
        }
      }
    }
  });

});
