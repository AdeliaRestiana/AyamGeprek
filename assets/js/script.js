// Custom Scripts for Ayam Geprek Maseko

document.addEventListener("DOMContentLoaded", function() {
    // Initialize tooltips or other Bootstrap components if needed
    console.log("Ayam Geprek Maseko initialized.");
});

// Update qty in cart
function updateQty(id, change) {
    let input = document.getElementById('qty_' + id);
    if(input) {
        let current = parseInt(input.value);
        let newVal = current + change;
        if(newVal >= 1) {
            input.value = newVal;
        }
    }
}
