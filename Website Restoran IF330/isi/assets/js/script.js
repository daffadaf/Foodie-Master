"use strict";

let total = 0;

function addToOrder(foodName) {
  const orderButton = document.querySelector(
    `.food-menu-btn[data-food="${foodName}"]`
  );
  const foodPrice = parseFloat(orderButton.getAttribute("data-price"));
  const newCount = parseInt(orderButton.textContent.match(/\d+/));

  // Calculate the subtotal for this food item
  const subtotal = newCount * foodPrice;

  // Update the total price
  total += subtotal;

  // You can display the total price on the page or store it for use in "orders.php"
  document.getElementById("total-price").textContent = `$${total.toFixed(2)}`;

  // Update the "Order Now" button text
  orderButton.textContent = `Order Now (${newCount})`;

  if (newCount === 1) {
    createRemoveButton(foodName);
  }

  if (newCount > 0) {
    showRemoveButton(foodName);
  }
}

//////////////////////////////////

let currentFood = null;

function editFood(food) {
  // Get the food details and populate the edit form
  const foodCard = document.querySelector(`[data-food="${food}"]`);
  const foodName = foodCard.querySelector(".card-title").textContent;
  const foodPrice = foodCard.querySelector(".price").textContent;

  document.getElementById("food-name").value = foodName;
  document.getElementById("food-price").value = parseFloat(foodPrice.slice(1));

  currentFood = food;
  document.getElementById("edit-form").style.display = "block";
}

function saveFood() {
  // Get the updated food details and update the food card
  const foodName = document.getElementById("food-name").value;
  const foodPrice = document.getElementById("food-price").value;

  const foodCard = document.querySelector(`[data-food="${currentFood}"]`);
  foodCard.querySelector(".card-title").textContent = foodName;
  foodCard.querySelector(".price").textContent = `$${foodPrice.toFixed(2)}`;

  // Close the edit form
  cancelEdit();
}

function cancelEdit() {
  document.getElementById("edit-form").style.display = "none";
  currentFood = null;
}

////////////////////////////////////

// Function to initialize and update the counters when the page loads
function initializeCounters() {
  const orderButtons = document.querySelectorAll(".food-menu-btn");

  orderButtons.forEach(function (button) {
    const foodName = button.getAttribute("data-food");
    const existingCount = localStorage.getItem(foodName);

    if (existingCount) {
      button.textContent = `Order Now (${existingCount})`;
    }
  });
}

// Call the initializeCounters function when the page loads
window.addEventListener("load", initializeCounters);

function addToOrder(foodName) {
  const existingCount = localStorage.getItem(foodName);
  const newCount = (existingCount ? parseInt(existingCount, 10) : 0) + 1;

  localStorage.setItem(foodName, newCount);

  const orderButton = document.querySelector(
    `.food-menu-btn[data-food="${foodName}"]`
  );
  orderButton.textContent = `Order Now (${newCount})`;
}

function removeFromOrder(foodName) {
  const existingCount = localStorage.getItem(foodName);
  if (existingCount && existingCount > 0) {
    const newCount = existingCount - 1;
    localStorage.setItem(foodName, newCount);

    const orderButton = document.querySelector(
      `.food-menu-btn[data-food="${foodName}"]`
    );
    orderButton.textContent = `Order Now (${newCount})`;
  }
}

// Clear local storage when the page is refreshed
window.addEventListener("beforeunload", function () {
  localStorage.clear();
});

///////////////////////////////////

var loginButtons = document.querySelectorAll(".loginButton");

// Add a click event listener to each login button
loginButtons.forEach(function (button) {
  button.addEventListener("click", function () {
    window.location.href = "login.php";
  });
});

/**
 * navbar toggle
 */

const navbar = document.querySelector("[data-navbar]");
const navbarLinks = document.querySelectorAll("[data-nav-link]");
const menuToggleBtn = document.querySelector("[data-menu-toggle-btn]");

menuToggleBtn.addEventListener("click", function () {
  navbar.classList.toggle("active");
  this.classList.toggle("active");
});

for (let i = 0; i < navbarLinks.length; i++) {
  navbarLinks[i].addEventListener("click", function () {
    navbar.classList.toggle("active");
    menuToggleBtn.classList.toggle("active");
  });
}

/**
 * header sticky & back to top
 */

const header = document.querySelector("[data-header]");
const backTopBtn = document.querySelector("[data-back-top-btn]");

window.addEventListener("scroll", function () {
  if (window.scrollY >= 100) {
    header.classList.add("active");
    backTopBtn.classList.add("active");
  } else {
    header.classList.remove("active");
    backTopBtn.classList.remove("active");
  }
});

/**
 * search box toggle
 */

const searchBtn = document.querySelector("[data-search-btn]");
const searchContainer = document.querySelector("[data-search-container]");
const searchSubmitBtn = document.querySelector("[data-search-submit-btn]");
const searchCloseBtn = document.querySelector("[data-search-close-btn]");

const searchBoxElems = [searchBtn, searchSubmitBtn, searchCloseBtn];

for (let i = 0; i < searchBoxElems.length; i++) {
  searchBoxElems[i].addEventListener("click", function () {
    searchContainer.classList.toggle("active");
    document.body.classList.toggle("active");
  });
}

/**
 * move cycle on scroll
 */

const deliveryBoy = document.querySelector("[data-delivery-boy]");

let deliveryBoyMove = -80;
let lastScrollPos = 0;

window.addEventListener("scroll", function () {
  let deliveryBoyTopPos = deliveryBoy.getBoundingClientRect().top;

  if (deliveryBoyTopPos < 500 && deliveryBoyTopPos > -250) {
    let activeScrollPos = window.scrollY;

    if (lastScrollPos < activeScrollPos) {
      deliveryBoyMove += 1;
    } else {
      deliveryBoyMove -= 1;
    }

    lastScrollPos = activeScrollPos;
    deliveryBoy.style.transform = `translateX(${deliveryBoyMove}px)`;
  }
});
