/* Add product to cart */
function addToCart(name, price, image) {
    price = parseFloat(price); // make sure price is numeric
    if (isNaN(price)) price = 0;

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let item = cart.find(i => i.name === name);

    if (item) {
        item.quantity += 1;
    } else {
        cart.push({ name, price, image, quantity: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    alert(name + ' added to cart');
    loadCart();
    updateCartCount();
}

function loadCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let cartDiv = document.getElementById('cart-items');
    let totalSpan = document.getElementById('total');
    if (!cartDiv || !totalSpan) return; // only run if cart page exists

    let total = 0;
    cartDiv.innerHTML = '';

    if (cart.length === 0) {
        cartDiv.innerHTML = '<li>Your cart is empty.</li>';
    } else {
        cart.forEach((item, index) => {
            const itemName = item.name || "Unnamed Product";
            const itemPrice = parseFloat(item.price) || 0;
            const itemQuantity = item.quantity || 1;

            total += itemPrice * itemQuantity;

            cartDiv.innerHTML += `
                <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
                    ${item.image ? `<img src="${item.image}" width="50" />` : ''}
                    <strong>${itemName}</strong> - Rs.${itemPrice.toFixed(2)} x ${itemQuantity} = Rs.${(itemPrice * itemQuantity).toFixed(2)}<br>
                    <button onclick="updateQuantity(${index}, 1)">+</button>
                    <button onclick="updateQuantity(${index}, -1)">-</button>
                    <button onclick="removeItem(${index})">Remove</button>
                </div>
            `;
        });
    }

    totalSpan.innerText = total.toFixed(2);
    updateCartCount();
}

/* Update quantity */
function updateQuantity(index, change) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart[index].quantity += change;

    if (cart[index].quantity <= 0) cart.splice(index, 1);

    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartCount();
}

/* Remove item */
function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartCount();
}

/* Update cart count in header */
function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCountElem = document.getElementById('cart-count');
    if (cartCountElem) cartCountElem.innerText = count;
}

/* Clear cart */
function clearCart() {
    localStorage.removeItem('cart');
    loadCart();
    updateCartCount();
}

/* Run on page load */
document.addEventListener('DOMContentLoaded', () => {
    loadCart();
    updateCartCount();
});
