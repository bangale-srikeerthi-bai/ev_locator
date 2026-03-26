// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if(!form) return true;
    
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if(!input.value.trim()) {
            input.style.borderColor = '#f44336';
            isValid = false;
        } else {
            input.style.borderColor = '#ddd';
        }
    });
    
    return isValid;
}

// Show notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.padding = '1rem';
    notification.style.borderRadius = '5px';
    notification.style.color = 'white';
    notification.style.backgroundColor = type === 'success' ? '#4caf50' : '#f44336';
    notification.style.zIndex = '1000';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Search functionality
function searchStations() {
    const searchTerm = document.getElementById('searchInput')?.value.toLowerCase();
    if(!searchTerm) return;
    
    const stations = document.querySelectorAll('.station-card');
    stations.forEach(station => {
        const text = station.innerText.toLowerCase();
        station.style.display = text.includes(searchTerm) ? 'block' : 'none';
    });
}

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Mobile menu toggle
function toggleMobileMenu() {
    const navMenu = document.querySelector('.nav-menu');
    if(navMenu) {
        navMenu.classList.toggle('active');
    }
}

// Load more stations
let currentPage = 1;
function loadMoreStations() {
    currentPage++;
    // AJAX call to load more stations
    showNotification('Loading more stations...');
}

// Book station
function bookStation(stationId) {
    if(confirm('Would you like to book this charging station?')) {
        window.location.href = `booking.php?station_id=${stationId}`;
    }
}

// Rate station
function rateStation(stationId, rating) {
    fetch('rate_station.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            station_id: stationId,
            rating: rating
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification('Thank you for rating!');
        }
    });
}