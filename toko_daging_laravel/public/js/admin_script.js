let menu = document.querySelector('#menu-btn');
let sidebar = document.querySelector('#sidebar');
let overlay = document.querySelector('#sidebar-overlay');
let sidebarToggle = document.querySelector('#sidebar-toggle');

// Mobile menu toggle
menu.onclick = () => {
   sidebar.classList.toggle('mobile-active');
   overlay.classList.toggle('active');
};

// Sidebar collapse/expand toggle
sidebarToggle.onclick = () => {
   sidebar.classList.toggle('collapsed');
};

// Close mobile sidebar when clicking overlay
overlay.onclick = () => {
   sidebar.classList.remove('mobile-active');
   overlay.classList.remove('active');
};

// Close mobile sidebar when clicking on a link
document.querySelectorAll('.sidebar-link').forEach(link => {
   link.onclick = () => {
      sidebar.classList.remove('mobile-active');
      overlay.classList.remove('active');

      // Remove active class from all links
      document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));

      // Add active class to clicked link
      link.classList.add('active');
   };
});

// Set active link based on current page
document.addEventListener('DOMContentLoaded', function() {
   const currentPath = window.location.pathname;
   document.querySelectorAll('.sidebar-link').forEach(link => {
      if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
         link.classList.add('active');
      }
   });
});

// Logout modal functionality
let logoutModal = document.getElementById('logout-modal');
let logoutLink = document.getElementById('logout-link');
let closeBtn = document.getElementsByClassName('close')[0];
let cancelBtn = document.getElementById('cancel-logout');
let confirmBtn = document.getElementById('confirm-logout');

// Open modal when logout link is clicked
logoutLink.onclick = function(event) {
    event.preventDefault();
    logoutModal.style.display = 'block';
}

// Close modal when close button is clicked
closeBtn.onclick = function() {
    logoutModal.style.display = 'none';
}

// Close modal when cancel button is clicked
cancelBtn.onclick = function() {
    logoutModal.style.display = 'none';
}

// Confirm logout when confirm button is clicked
confirmBtn.onclick = function() {
    window.location.href = 'logout.php';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    if (event.target == logoutModal) {
        logoutModal.style.display = 'none';
    }
}

// Profile dropdown functionality
let userBtn = document.querySelector('#user-btn');
let accountBox = document.querySelector('.account-box');

userBtn.onclick = () => {
    accountBox.classList.toggle('active');
};

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!userBtn.contains(e.target) && !accountBox.contains(e.target)) {
        accountBox.classList.remove('active');
    }
});
