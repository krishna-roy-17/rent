
document.addEventListener("DOMContentLoaded", function () {
  /* =====================
      CAROUSEL SECTION
  ===================== */
  const cards = document.querySelectorAll(".card");
  const dots = document.querySelectorAll(".dot");
  const leftArrow = document.querySelector(".nav-arrow.left");
  const rightArrow = document.querySelector(".nav-arrow.right");

  let currentIndex = 0;
  let isAnimating = false;
  let autoSlideInterval;

  function updateCarousel(newIndex) {
    if (!cards.length) return; // no carousel on this page
    if (isAnimating) return;
    isAnimating = true;

    currentIndex = (newIndex + cards.length) % cards.length;

    cards.forEach((card, i) => {
      const offset = (i - currentIndex + cards.length) % cards.length;

      card.classList.remove(
        "center",
        "left-1",
        "left-2",
        "right-1",
        "right-2",
        "hidden"
      );

      if (offset === 0) {
        card.classList.add("center");
      } else if (offset === 1) {
        card.classList.add("right-1");
      } else if (offset === 2) {
        card.classList.add("right-2");
      } else if (offset === cards.length - 1) {
        card.classList.add("left-1");
      } else if (offset === cards.length - 2) {
        card.classList.add("left-2");
      } else {
        card.classList.add("hidden");
      }
    });

    dots.forEach((dot, i) => {
      dot.classList.toggle("active", i === currentIndex);
    });

    setTimeout(() => {
      isAnimating = false;
    }, 1000);
  }

  // Arrow controls
  if (leftArrow) {
    leftArrow.addEventListener("click", () => {
      updateCarousel(currentIndex - 1);
    });
  }

  if (rightArrow) {
    rightArrow.addEventListener("click", () => {
      updateCarousel(currentIndex + 1);
    });
  }

  // Dots
  if (dots.length) {
    dots.forEach((dot, i) => {
      dot.addEventListener("click", () => {
        updateCarousel(i);
      });
    });
  }

  // Card click
  if (cards.length) {
    cards.forEach((card, i) => {
      card.addEventListener("click", () => {
        updateCarousel(i);
      });
    });
  }

  // Keyboard navigation
  document.addEventListener("keydown", (e) => {
    if (!cards.length) return;
    if (e.key === "ArrowLeft") {
      updateCarousel(currentIndex - 1);
    } else if (e.key === "ArrowRight") {
      updateCarousel(currentIndex + 1);
    }
  });

  // Touch swipe
  let touchStartX = 0;
  let touchEndX = 0;

  document.addEventListener("touchstart", (e) => {
    touchStartX = e.changedTouches[0].screenX;
  });

  document.addEventListener("touchend", (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  });

  function handleSwipe() {
    if (!cards.length) return;
    const swipeThreshold = 50;
    const diff = touchStartX - touchEndX;

    if (Math.abs(diff) > swipeThreshold) {
      if (diff > 0) {
        updateCarousel(currentIndex + 1);
      } else {
        updateCarousel(currentIndex - 1);
      }
    }
  }

  // Init carousel only if cards exist
  if (cards.length) {
    updateCarousel(0);

    autoSlideInterval = setInterval(() => {
      updateCarousel(currentIndex + 1);
    }, 3000);
  }

  /* =====================
      FEEDBACK MODAL SECTION
  ===================== */
  const modal = document.getElementById("feedbackModal");
  const mainContent = document.getElementById("mainContent");
  const feedbackBox = document.querySelector(".feedback-box");
  const closeBtn = document.querySelector(".close");
  const feedbackForm = document.getElementById("feedbackForm");
  // Open modal
  if (feedbackBox) {
  feedbackBox.addEventListener("click", function () {

    if (!isUserLoggedIn) {
      window.location.href = "/rent/includes/login.php";
      return;
    }

    // User is logged in → open modal
    if (modal && mainContent) {
      modal.style.display = "block";
      mainContent.classList.add("blurred");
    }
  });
}


  // Close modal (X button)
  if (closeBtn && modal && mainContent) {
    closeBtn.addEventListener("click", function () {
      modal.style.display = "none";
      mainContent.classList.remove("blurred");
    });
  }

  // Close modal (click outside)
  if (modal && mainContent) {
    window.addEventListener("click", function (e) {
      if (e.target === modal) {
        modal.style.display = "none";
        mainContent.classList.remove("blurred");
      }
    });
  }

  // Handle feedback form
  if (feedbackForm && modal && mainContent) {
    feedbackForm.addEventListener("submit", function (e) {
      // e.preventDefault();
      // alert("Thank you for your feedback!");
      modal.style.display = "none";
      mainContent.classList.remove("blurred");
      // this.reset();
    });
  }
  const searchInput = document.getElementById("categorySearch");
    const categoryList = document.getElementById("categoryList");
    const listItems = categoryList.getElementsByTagName("li");

    searchInput.addEventListener("keyup", function() {
        const filter = searchInput.value.toLowerCase();
        for (let i = 0; i < listItems.length; i++) {
            const a = listItems[i].getElementsByTagName("a")[0];
            const textValue = a.textContent || a.innerText;
            listItems[i].style.display = textValue.toLowerCase().includes(filter)
                ? ""
                : "none";
        }
    });
    
// history.pushState(null, null, location.href);
// window.onpopstate = function () {
//     history.go(1);
// };

/* =====================
   PROFILE DROPDOWN FIX
===================== */

const profileBtn = document.getElementById("profileBtn");
const profileMenu = document.getElementById("profileMenu");

if (profileBtn && profileMenu) {

    profileBtn.addEventListener("click", function (e) {
        e.stopPropagation(); // 🔑 prevent document click
        profileMenu.classList.toggle("show");
    });

    // Close when clicking outside
    document.addEventListener("click", function () {
        profileMenu.classList.remove("show");
    });
}

   const bookingFrom = document.getElementById("booking_from");
const bookingTo   = document.getElementById("booking_to");
const qtyInput    = document.getElementById("qty");

if (bookingFrom && bookingTo) {
    bookingFrom.addEventListener("change", function () {
        let fromDate = this.value;

        if (fromDate) {
            let minToDate = new Date(fromDate);
            minToDate.setDate(minToDate.getDate() + 1);

            bookingTo.min = minToDate.toISOString().split('T')[0];
            bookingTo.value = "";
        }
    });
}

if (qtyInput) {
    qtyInput.addEventListener("input", function () {
        if (this.value <= 0) {
            this.value = 1;
        }
    });
}

function checkAvailability() {
    let from = document.getElementById("booking_from").value;
    let to = document.getElementById("booking_to").value;
    let equipmentId = document.getElementById("availability").dataset.eid;
    let qty = document.getElementById("qty").value;
    if(from && to && equipmentId){
       fetch(
  "check_availability.php?id=" + equipmentId +
  "&from=" + from +
  "&to=" + to +
  "&qty=" + qty
)
        .then(res => res.text())
        .then(data => {
            document.getElementById("availability").innerHTML = data;
        });
    }
}



if (bookingFrom && bookingTo) {
    bookingFrom.addEventListener("change", checkAvailability);
    bookingTo.addEventListener("change", checkAvailability);

}
// window.addEventListener("pageshow", function(event) {
//     if (event.persisted || performance.getEntriesByType("navigation")[0].type === "back_forward") {
//         // mimic Facebook behavior: Back shows blank / forces reload
//         document.body.innerHTML = ""; // blank the page
//         window.stop(); // stop further rendering
//     }
// });

});




