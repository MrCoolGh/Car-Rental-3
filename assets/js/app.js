'use strict';

/**
 * navbar toggle
 */

const overlay = document.querySelector("[data-overlay]");
const navbar = document.querySelector("[data-navbar]");
const navToggleBtn = document.querySelector("[data-nav-toggle-btn]");
const navbarLinks = document.querySelectorAll("[data-nav-link]");

const navToggleFunc = function () {
  navToggleBtn.classList.toggle("active");
  navbar.classList.toggle("active");
  overlay.classList.toggle("active");
}

navToggleBtn.addEventListener("click", navToggleFunc);
overlay.addEventListener("click", navToggleFunc);

for (let i = 0; i < navbarLinks.length; i++) {
  navbarLinks[i].addEventListener("click", navToggleFunc);
}


/**
 * header active on scroll
 */

const header = document.querySelector("[data-header]");

window.addEventListener("scroll", function () {
  window.scrollY >= 10 ? header.classList.add("active")
      : header.classList.remove("active");
});


// Show/hide custom pick up location box
const pickupSelect = document.getElementById('pickup-location');
const customPickupGroup = document.getElementById('custom-pickup-group');
pickupSelect.addEventListener('change', function () {
  if (pickupSelect.value === 'other') {
    customPickupGroup.style.display = '';
  } else {
    customPickupGroup.style.display = 'none';
  }
});


// Admin approve/cancel booking logic (front-end demo)
document.addEventListener('DOMContentLoaded', function () {
  const bookingsList = document.getElementById('adminBookingsList');
  const noBookingsMessage = document.getElementById('adminNoBookingsMessage');

  function checkNoBookings() {
    const bookings = bookingsList.querySelectorAll('.admin-booking-item');
    if (bookings.length === 0) {
      noBookingsMessage.style.display = "block";
    } else {
      noBookingsMessage.style.display = "none";
    }
  }

  bookingsList.addEventListener('click', function (e) {
    // Approve
    if (e.target.closest('.admin-approve-btn') && !e.target.closest('.admin-approve-btn').disabled) {
      const item = e.target.closest('.admin-booking-item');
      item.querySelector('.admin-booking-status').textContent = "Approved";
      item.querySelector('.admin-booking-status').className = "admin-booking-status admin-booking-status-approved";
      item.querySelector('.admin-approve-btn').disabled = true;
      item.querySelector('.admin-cancel-btn').disabled = false;
    }
    // Cancel
    if (e.target.closest('.admin-cancel-btn') && !e.target.closest('.admin-cancel-btn').disabled) {
      const item = e.target.closest('.admin-booking-item');
      item.querySelector('.admin-booking-status').textContent = "Canceled";
      item.querySelector('.admin-booking-status').className = "admin-booking-status admin-booking-status-canceled";
      item.querySelector('.admin-approve-btn').disabled = false;
      item.querySelector('.admin-cancel-btn').disabled = true;
    }
  });

  checkNoBookings();
});


// Disable edit buttons for approved bookings (if not manually set in HTML)
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.booking-item').forEach(function (item) {
    const status = item.querySelector('.booking-status');
    const editBtn = item.querySelector('.booking-edit-btn');
    if (status && editBtn && status.classList.contains('booking-status-approved')) {
      editBtn.disabled = true;
      editBtn.style.background = '#b7d4f9';
      editBtn.style.cursor = 'not-allowed';
      editBtn.style.opacity = '.8';
    }
  });
});


// Main image preview
document.getElementById('car-main-photo').addEventListener('change', function (e) {
  const preview = document.getElementById('mainPhotoPreview');
  preview.innerHTML = "";
  if (e.target.files && e.target.files[0]) {
    const img = document.createElement('img');
    img.src = URL.createObjectURL(e.target.files[0]);
    img.className = "add-car-gallery-preview";
    preview.appendChild(img);
  }
});

// Gallery preview (max 6)
document.getElementById('car-gallery').addEventListener('change', function (e) {
  const preview = document.getElementById('galleryPreview');
  preview.innerHTML = "";
  const files = Array.from(e.target.files).slice(0, 6);
  files.forEach(file => {
    const img = document.createElement('img');
    img.src = URL.createObjectURL(file);
    img.className = "add-car-gallery-preview";
    preview.appendChild(img);
  });
});

// Optional: Prevent selecting more than 6 gallery images
document.getElementById('car-gallery').addEventListener('input', function (e) {
  if (this.files.length > 6) {
    alert("You can only upload up to 6 gallery images.");
    this.value = "";
    document.getElementById('galleryPreview').innerHTML = "";
  }
});




// Manage users table with search functionality
function searchUsers() {
  var input = document.getElementById('userSearchInput').value.toLowerCase();
  var rows = document.getElementById('usersTableBody').getElementsByTagName('tr');
  for (let i = 0; i < rows.length; i++) {
    const name = rows[i].cells[1].textContent.toLowerCase();
    const email = rows[i].cells[2].textContent.toLowerCase();
    const phone = rows[i].cells[3].textContent.toLowerCase();
    if (name.indexOf(input) > -1 || email.indexOf(input) > -1 || phone.indexOf(input) > -1) {
      rows[i].style.display = "";
    } else {
      rows[i].style.display = "none";
    }
  }
}

// Fake change role handler
function changeRole(btn) {
  let row = btn.closest('tr');
  let roleCell = row.cells[5].querySelector('.user-status');
  if (roleCell.textContent.trim() === "Admin") {
    roleCell.textContent = "User";
    roleCell.classList.remove("admin");
    alert("Role changed to User (Connect to backend to make permanent)");
  } else {
    roleCell.textContent = "Admin";
    roleCell.classList.add("admin");
    alert("Role changed to Admin (Connect to backend to make permanent)");
  }
}

// Fake delete user handler
function deleteUser(btn) {
  if(confirm("Are you sure you want to delete this user? This action cannot be undone.")) {
    let row = btn.closest('tr');
    row.style.display = "none";
    alert("User deleted. (Connect to backend to make permanent)");
  }
}

// Optional: live search as you type
document.getElementById('userSearchInput').addEventListener('input', searchUsers);








// profile
document.getElementById('profileAvatarInput').addEventListener('change', function(e) {
  if (e.target.files && e.target.files[0]) {
    document.getElementById('profileAvatarPreview').src = URL.createObjectURL(e.target.files[0]);
  }
});

// Optionally prevent profile form submission for demo
document.getElementById('profileForm').addEventListener('submit', function(e){
  // Remove this block when integrating with backend!
  e.preventDefault();
  alert("Profile updated! (Demo only - connect to backend for real update)");
});

// Password change demo handling
document.getElementById('changePasswordForm').addEventListener('submit', function(e){
  e.preventDefault();
  const np = document.getElementById('newPassword').value;
  const cp = document.getElementById('confirmPassword').value;
  if(np !== cp){
    alert("New passwords do not match!");
    return;
  }
  alert("Password updated! (Demo only - connect to backend for real update)");
  // Reset form
  e.target.reset();
});

// NAVBAR PROFILE DROPDOWN LOGIC
document.addEventListener('DOMContentLoaded', function() {
  const profileDropdown = document.getElementById('headerProfileDropdown');
  if (!profileDropdown) return;

  profileDropdown.addEventListener('click', function(e) {
    e.stopPropagation();
    profileDropdown.classList.toggle('open');
  });

  // Close dropdown when clicking outside
  document.addEventListener('click', function() {
    profileDropdown.classList.remove('open');
  });

  // Optional: prevent dropdown from closing when clicking inside the dropdown menu
  const dropdownMenu = document.getElementById('headerDropdownMenu');
  if (dropdownMenu) {
    dropdownMenu.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  }
});


// Profile dropdown logic
document.addEventListener('DOMContentLoaded', function() {
  const profileDropdown = document.getElementById('acProfileDropdown');
  if (profileDropdown) {
    profileDropdown.addEventListener('click', function(e) {
      e.stopPropagation();
      profileDropdown.classList.toggle('open');
    });
    document.addEventListener('click', function() {
      profileDropdown.classList.remove('open');
    });
    const dropdownMenu = document.getElementById('acDropdownMenu');
    if (dropdownMenu) {
      dropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }
  }






  // Car actions
  document.querySelectorAll('.ac-car-delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      if (confirm("Are you sure you want to delete this car? This action cannot be undone.")) {
        let card = btn.closest('.ac-car-card');
        card.remove();
        checkCarsListEmpty();
        alert("Car deleted. (Integrate with backend to make permanent)");
      }
    });
  });

  document.querySelectorAll('.ac-car-hide-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      let isHidden = btn.classList.contains('hidden');
      if (isHidden) {
        btn.classList.remove('hidden');
        btn.innerHTML = '<i class="fas fa-eye-slash"></i> Hide';
        alert("Car is now visible. (Integrate with backend to make permanent)");
      } else {
        btn.classList.add('hidden');
        btn.innerHTML = '<i class="fas fa-eye"></i> Show';
        alert("Car is now hidden. (Integrate with backend to make permanent)");
      }
    });
  });

  function checkCarsListEmpty() {
    let carCards = document.querySelectorAll('.ac-car-card');
    let noCarsMsg = document.getElementById('acNoCarsMessage');
    if (noCarsMsg) {
      noCarsMsg.style.display = carCards.length === 0 ? '' : 'none';
    }
  }
  // Initial check in case there are zero cars
  (function checkCarsListEmptyInit() {
    let carCards = document.querySelectorAll('.ac-car-card');
    let noCarsMsg = document.getElementById('acNoCarsMessage');
    if (noCarsMsg) {
      noCarsMsg.style.display = carCards.length === 0 ? '' : 'none';
    }
  })();
});







// Profile dropdown logic and dynamic pick up location
document.addEventListener('DOMContentLoaded', function() {
  // Profile Dropdown
  const profileDropdown = document.getElementById('cbProfileDropdown');
  if (profileDropdown) {
    profileDropdown.addEventListener('click', function(e) {
      e.stopPropagation();
      profileDropdown.classList.toggle('open');
    });
    document.addEventListener('click', function() {
      profileDropdown.classList.remove('open');
    });
    const dropdownMenu = document.getElementById('cbDropdownMenu');
    if (dropdownMenu) {
      dropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }
  }

  // Pick up location dynamic field
  const typeSelect = document.getElementById('pickup-location-type');
  const customField = document.getElementById('custom-location-field');
  const customInput = document.getElementById('pickup-location-custom');

  if (typeSelect && customField && customInput) {
    typeSelect.addEventListener('change', function() {
      if (typeSelect.value === 'custom') {
        customField.style.display = '';
        customInput.required = true;
      } else {
        customField.style.display = 'none';
        customInput.required = false;
        customInput.value = '';
      }
    });
  }

  // Handle form submission
  const editBookingForm = document.getElementById('cbEditBookingForm');
  if (editBookingForm) {
    editBookingForm.addEventListener('submit', function(e) {
      e.preventDefault();
      alert('Booking changes saved! (Integrate with backend for real saving)');
      window.location.href = "CustomerBookings.php";
    });
  }
});




//ADMIN BOOKINGS PAGE LOGIC
// NAVBAR PROFILE DROPDOWN LOGIC
document.addEventListener('DOMContentLoaded', function() {
  const profileDropdown = document.getElementById('headerProfileDropdown');
  if (!profileDropdown) return;

  profileDropdown.addEventListener('click', function(e) {
    e.stopPropagation();
    profileDropdown.classList.toggle('open');
  });

  // Close dropdown when clicking outside
  document.addEventListener('click', function() {
    profileDropdown.classList.remove('open');
  });

  // Optional: prevent dropdown from closing when clicking inside the dropdown menu
  const dropdownMenu = document.getElementById('headerDropdownMenu');
  if (dropdownMenu) {
    dropdownMenu.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  }

  // Hide "No bookings" message if there are bookings, else show it
  const bookingsList = document.getElementById('adminBookingsList');
  const noBookingsMsg = document.getElementById('adminNoBookingsMessage');
  if (bookingsList && noBookingsMsg) {
    // Count booking items (excluding the no-bookings div itself)
    const bookingItems = bookingsList.querySelectorAll('.admin-booking-item');
    if (bookingItems.length === 0) {
      noBookingsMsg.style.display = '';
    } else {
      noBookingsMsg.style.display = 'none';
    }
  }
});