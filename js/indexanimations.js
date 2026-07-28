  document.addEventListener('DOMContentLoaded', function() {
  const commentRows = document.querySelectorAll('.lastrow');
  
  function checkVisibility() {
    commentRows.forEach(row => {
      const rect = row.getBoundingClientRect();
      const isVisible = (rect.top <= window.innerHeight * 0.75);
      
      if (isVisible) {
        row.classList.add('visible');
      }
    });
  }
  
  // Check on load
  checkVisibility();
  
  // Check on scroll
  window.addEventListener('scroll', checkVisibility);
});



  document.addEventListener('DOMContentLoaded', function() {
  const commentRows = document.querySelectorAll('.aboutpara');
  
  function checkVisibility() {
    commentRows.forEach(row => {
      const rect = row.getBoundingClientRect();
      const isVisible = (rect.top <= window.innerHeight * 0.75);
      
      if (isVisible) {
        row.classList.add('visible');
      }
    });
  }
  
  // Check on load
  checkVisibility();
  
  // Check on scroll
  window.addEventListener('scroll', checkVisibility);
});

  document.addEventListener('DOMContentLoaded', function() {
  const commentRows = document.querySelectorAll('.aboutimg');
  
  function checkVisibility() {
    commentRows.forEach(row => {
      const rect = row.getBoundingClientRect();
      const isVisible = (rect.top <= window.innerHeight * 0.75);
      
      if (isVisible) {
        row.classList.add('visible');
      }
    });
  }
  
  // Check on load
  checkVisibility();
  
  // Check on scroll
  window.addEventListener('scroll', checkVisibility);
});


  document.addEventListener('DOMContentLoaded', function() {
  const commentRows = document.querySelectorAll('.ytvideo');
  
  function checkVisibility() {
    commentRows.forEach(row => {
      const rect = row.getBoundingClientRect();
      const isVisible = (rect.top <= window.innerHeight * 0.75);
      
      if (isVisible) {
        row.classList.add('visible');
      }
    });
  }
  
  // Check on load
  checkVisibility();
  
  // Check on scroll
  window.addEventListener('scroll', checkVisibility);
});


  document.addEventListener('DOMContentLoaded', function() {
  const commentRows = document.querySelectorAll('.description');
  
  function checkVisibility() {
    commentRows.forEach(row => {
      const rect = row.getBoundingClientRect();
      const isVisible = (rect.top <= window.innerHeight * 0.75);
      
      if (isVisible) {
        row.classList.add('visible');
      }
    });
  }
  
  // Check on load
  checkVisibility();
  
  // Check on scroll
  window.addEventListener('scroll', checkVisibility);
});


  document.addEventListener('DOMContentLoaded', function() {
  const commentRows = document.querySelectorAll('.topic h1');
  
  function checkVisibility() {
    commentRows.forEach(row => {
      const rect = row.getBoundingClientRect();
      const isVisible = (rect.top <= window.innerHeight * 0.75);
      
      if (isVisible) {
        row.classList.add('visible');
      }
    });
  }
  
  // Check on load
  checkVisibility();
  
  // Check on scroll
  window.addEventListener('scroll', checkVisibility);
});


  document.addEventListener('DOMContentLoaded', function() {
  const commentRows = document.querySelectorAll('.rowcategory');
  
  function checkVisibility() {
    commentRows.forEach(row => {
      const rect = row.getBoundingClientRect();
      const isVisible = (rect.top <= window.innerHeight * 0.90);
      
      if (isVisible) {
        row.classList.add('visible');
      }
    });
  }
  
  // Check on load
  checkVisibility();
  
  // Check on scroll
  window.addEventListener('scroll', checkVisibility);
});

