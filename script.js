
 /*CART FUNCTIONS*/

function addToCart(name, price, image) {
    price = parseFloat(price); 
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let item = cart.find(i => i.name === name);
    if (item) {
        item.quantity += 1;
    } else {
        cart.push({ name, price, image, quantity: 1 });
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(name + ' added to cart');
    updateCartCount(); // update cart count after adding
}

function loadCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let cartDiv = document.getElementById('cart-items');
    let totalSpan = document.getElementById('total');
    if (!cartDiv || !totalSpan) return; // only run if cart page exists

    let total = 0;
    cartDiv.innerHTML = '';
    cart.forEach((item, index) => {
        total += item.price * item.quantity;
        cartDiv.innerHTML += `
            <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
                <strong>${item.name}</strong> - Rs.${item.price} x ${item.quantity}<br>
                <button onclick="updateQuantity(${index}, 1)">+</button>
                <button onclick="updateQuantity(${index}, -1)">-</button>
                <button onclick="removeItem(${index})">Remove</button>
            </div>
        `;
    });
    totalSpan.innerText = total.toFixed(2);
}

function updateQuantity(index, change) {
    let cart = JSON.parse(localStorage.getItem('cart'));
    cart[index].quantity += change;
    if (cart[index].quantity <= 0) cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartCount();
}

function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('cart'));
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartCount();
}

function checkout() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
        alert("Cart is empty.");
        return;
    }

    const orderID = "ORD" + Math.floor(100000 + Math.random() * 900000);
    const orderData = {
        id: orderID,
        cart,
        status: "Pending"
    };

    localStorage.setItem(orderID, JSON.stringify(orderData));
    localStorage.setItem("latestOrder", JSON.stringify(orderData)); // Save latest order
    alert("Order placed! Your Order ID is: " + orderID);
    localStorage.removeItem('cart');
    loadCart();
    updateCartCount();
}

function clearCart() {
    localStorage.removeItem('cart');
    loadCart();
    updateCartCount();
}



/* SEARCH FUNCTION*/

function searchProduct() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return; // skip if no search bar on page

    const query = searchInput.value.trim().toLowerCase();
    if (!query) {
        alert("Please enter a product name to search.");
        return;
    }

    // Save query to localStorage for products page
    localStorage.setItem("searchQuery", query);
    window.location.href = "products.html";
}

/* HAMBURGER MENU*/

const menuToggle = document.getElementById("menu-toggle");
const navMenu = document.querySelector("nav ul");

if (menuToggle && navMenu) {
    menuToggle.addEventListener("click", () => {
        navMenu.classList.toggle("show");
    });
}


if (document.getElementById('cart-items')) {
    loadCart();
}

//prescription notifi
document.getElementById('prescriptionForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const notification = document.getElementById('notification');
    notification.style.display = 'block';

    setTimeout(() => {
        notification.style.display = 'none';
        this.submit(); // continue with form submission
    }, 2500); // hides after 2.5s
});
