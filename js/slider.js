document.addEventListener("DOMContentLoaded", () => {
    // ✅ First Slider (Review Slider)
    const container1 = document.querySelector(".review-container");
    const dots1 = document.querySelectorAll(".slider-dots button");
    const prevButton1 = document.getElementById("prevbuttons");
    const nextButton1 = document.getElementById("nextbuttons");
    let index1 = 0;

    function updateSlider1() {
        if (container1) {
            container1.style.transform = `translateX(-${index1 * 100}%)`;
        }
        if (dots1) {
            dots1.forEach((dot, i) => {
                dot.classList.toggle("active", i === index1);
            });
        }
    }

    if (prevButton1) {
        prevButton1.addEventListener("click", () => {
            index1 = (index1 === 0) ? dots1.length - 1 : index1 - 1;
            updateSlider1();
        });
    }

    if (nextButton1) {
        nextButton1.addEventListener("click", () => {
            index1 = (index1 === dots1.length - 1) ? 0 : index1 + 1;
            updateSlider1();
        });
    }

    if (dots1) {
        dots1.forEach((dot, i) => {
            dot.addEventListener("click", () => {
                index1 = i;
                updateSlider1();
            });
        });
    }

    // ✅ Second Slider (Image Slider)
    let currentIndex2 = 0;
    const slides2 = document.querySelectorAll(".slide");
    const dotsContainer2 = document.querySelector(".dots");
    const slider2 = document.querySelector(".slider");
    const prevButton2 = document.querySelector(".prev");
    const nextButton2 = document.querySelector(".next");

    // Create dots dynamically
    if (slides2 && dotsContainer2) {
        slides2.forEach((_, index) => {
            const dot = document.createElement("span");
            dot.classList.add("dot");
            if (index === 0) dot.classList.add("active");
            dotsContainer2.appendChild(dot);
        });
    }

    function updateSlider2() {
        if (currentIndex2 >= slides2.length) {
            currentIndex2 = 0;
        } else if (currentIndex2 < 0) {
            currentIndex2 = slides2.length - 1;
        }

        if (slider2) {
            slider2.style.transform = `translateX(-${currentIndex2 * 100}%)`;
        }

        if (dotsContainer2) {
            document.querySelectorAll(".dots .dot").forEach((dot, index) => {
                dot.classList.toggle("active", index === currentIndex2);
            });
        }
    }

    function moveSlide2(direction) {
        currentIndex2 += direction;
        updateSlider2();
    }

    function autoSlide2() {
        currentIndex2++;
        updateSlider2();
    }

    let slideInterval2 = setInterval(autoSlide2, 5000);

    if (slider2) {
        slider2.addEventListener("mouseenter", () => clearInterval(slideInterval2));
        slider2.addEventListener("mouseleave", () => slideInterval2 = setInterval(autoSlide2, 5000));
    }

    if (dotsContainer2) {
        document.querySelectorAll(".dots .dot").forEach((dot, index) => {
            dot.addEventListener("click", () => {
                currentIndex2 = index;
                updateSlider2();
            });
        });
    }

    if (prevButton2) {
        prevButton2.addEventListener("click", () => moveSlide2(-1));
    }

    if (nextButton2) {
        nextButton2.addEventListener("click", () => moveSlide2(1));
    }
});

function openForm() {
    document.getElementById("myForm").style.display = "block";
}

function closeForm() {
    document.getElementById("myForm").style.display = "none";
}