  function openForm() {
    document.getElementById("contactForm").style.display = "block";
  }

  function closeForm() {
    document.getElementById("contactForm").style.display = "none";
  }

  document.getElementById("popupForm").addEventListener("submit", function(e) {
    e.preventDefault();
    // Optional: send data to server here
    alert("Message sent!");
    this.reset();
    closeForm();
  });