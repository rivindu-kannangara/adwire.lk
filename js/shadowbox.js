  const shareBox = document.getElementById("shareBox");

  function toggleShareBox() {
    shareBox.classList.toggle("visible");
  }

  function closeShareBox() {
    shareBox.classList.remove("visible");
  }

  // Close if clicking outside
  document.addEventListener('click', function(event) {
    const wrapper = document.querySelector('.share-wrapper');
    if (!wrapper.contains(event.target)) {
      shareBox.classList.remove("visible");
    }
  });