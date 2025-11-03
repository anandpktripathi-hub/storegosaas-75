// Fix for sidebar toggle and content width
document.addEventListener('DOMContentLoaded', function() {
    // Get the toggle button
    const toggleBtn = document.querySelector('button[\\@click*="collapsed = !collapsed"]');
    
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            // Force layout recalculation
            setTimeout(function() {
                window.dispatchEvent(new Event('resize'));
            }, 300);
        });
    }
});