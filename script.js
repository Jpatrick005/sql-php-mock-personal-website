document.addEventListener('DOMContentLoaded', () => {
  // 1. NAVBAR SCROLL HIGHLIGHTING & HAMBURGER
  const navLinks = document.querySelectorAll('#nav-links a');
  const sections = document.querySelectorAll('section, header.hero');
  const hamburger = document.getElementById('hamburger');
  const navList = document.getElementById('nav-links');

  function updateActiveNav() {
    const top = window.scrollY;
    let current = '';

    sections.forEach(sec => {
      const offset = sec.offsetTop - 120;
      const height = sec.offsetHeight;
      if (top >= offset && top < offset + height) {
        current = sec.getAttribute('id');
      }
    });

    navLinks.forEach(link => {
      const href = link.getAttribute('href');
      link.classList.toggle('active', href === '#' + current);
    });
  }

  window.addEventListener('scroll', updateActiveNav);
  window.addEventListener('load', updateActiveNav);

  if (hamburger && navList) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('active');
      navList.classList.toggle('show');
    });

    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navList.classList.remove('show');
      });
    });
  }

  // 2. NUMBER COUNT UP ANIMATION
  const factsSection = document.querySelector('#quick-facts');
  const counters = document.querySelectorAll('.fact-number');
  let started = false; // Ensures animation runs only once

  if (factsSection && counters.length > 0) {
    const observer = new IntersectionObserver((entries) => {
      // Check if the section is visible on screen
      if (entries[0].isIntersecting && !started) {
        started = true;
        
        counters.forEach((counter) => {
          const target = parseFloat(counter.getAttribute('data-target'));
          const suffix = counter.getAttribute('data-suffix') || '';
          
          // Animation settings
          const duration = 2000; // Animation takes 2 seconds
          const stepTime = 20;   // Updates every 20ms
          const steps = duration / stepTime;
          const increment = target / steps;
          
          let current = 0;
          
          const timer = setInterval(() => {
            current += increment;
            
            if (current >= target) {
              counter.innerText = target + suffix;
              clearInterval(timer);
            } else {
              if (target % 1 !== 0) {
                counter.innerText = current.toFixed(1) + suffix;
              } else {
                counter.innerText = Math.ceil(current) + suffix;
              }
            }
          }, stepTime);
        });
      }
    }, { threshold: 0.5 });
    observer.observe(factsSection);
  }
});