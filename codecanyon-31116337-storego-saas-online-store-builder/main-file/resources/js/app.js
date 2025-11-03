import './bootstrap';

// Global event listener for dialog state changes
document.addEventListener('DOMContentLoaded', function() {
    // Listen for dialog open/close events
    document.addEventListener('dialog-change', function(event) {
        const isOpen = event.detail.open;
        const sidebar = document.querySelector('.sidebar-container');
        
        if (sidebar) {
            if (isOpen) {
                sidebar.style.zIndex = '50'; // Lower z-index when dialog is open
            } else {
                sidebar.style.zIndex = '999'; // Restore z-index when dialog is closed
            }
        }
    });
});