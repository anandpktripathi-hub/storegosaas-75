// Store the theme color globally
window.themeColor = '';

// Function to apply theme color to all elements
function applyGlobalThemeColor() {
    const color = window.themeColor;
    if (!color) return;
    
    // Apply to CSS variables
    document.documentElement.style.setProperty('--color-primary', color);
    
    // Apply to all bg-primary elements
    document.querySelectorAll('.bg-primary').forEach(el => {
        el.style.setProperty('background-color', color, 'important');
    });
    
    // Apply to all text-primary elements
    document.querySelectorAll('.text-primary').forEach(el => {
        el.style.setProperty('color', color, 'important');
    });
    
    // Apply to all border-primary elements
    document.querySelectorAll('.border-primary').forEach(el => {
        el.style.setProperty('border-color', color, 'important');
    });
    
    // Apply to all switches
    document.querySelectorAll('[role="switch"]').forEach(el => {
        if (el.getAttribute('data-state') === 'checked') {
            el.style.setProperty('background-color', color, 'important');
        } else {
            el.style.removeProperty('background-color');
        }
    });
    
    // Apply to all checkboxes
    document.querySelectorAll('[role="checkbox"]').forEach(el => {
        if (el.getAttribute('data-state') === 'checked') {
            el.style.setProperty('background-color', color, 'important');
        } else {
            el.style.removeProperty('background-color');
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Get initial color from CSS variable
    window.themeColor = getComputedStyle(document.documentElement).getPropertyValue('--color-primary').trim() || '#16a34a';
    
    // Apply color initially
    applyGlobalThemeColor();
    
    // Handle AJAX completions
    $(document).ajaxComplete(function() {
        setTimeout(applyGlobalThemeColor, 50);
    });
    
    // Handle DataTables draw events
    $(document).on('draw.dt', function() {
        setTimeout(applyGlobalThemeColor, 50);
    });
    
    // Handle external-toggle events (used in roles/index.blade.php)
    $(document).on('external-toggle', function() {
        setTimeout(applyGlobalThemeColor, 10);
    });
    
    // Handle input events
    $(document).on('input', function() {
        setTimeout(applyGlobalThemeColor, 10);
    });
    
    // Set up a periodic check for new elements
    setInterval(applyGlobalThemeColor, 1000);
});