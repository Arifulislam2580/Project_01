// Function to add item to cart
function addToCart(foodID, foodName, price) {
    // Get the selected quantity
    var quantityInput = document.getElementById("quantity" + foodID).value;

    // Parse quantity to integer
    var quantity = parseInt(quantityInput);

    // Validate quantity
    if (isNaN(quantity) || quantity <= 0) {
        alert("Please enter a valid quantity.");
        return;
    }

    // Calculate total price for this item
    var totalItemPrice = price * quantity;

    // Create a new div element for the selected food item
    var itemDiv = document.createElement("div");
    itemDiv.classList.add("selected-item");

    // Populate the div with the selected food item information
    itemDiv.innerHTML = `
    <p class="food-name">${foodName}</p>
    <p class="quantity">Quantity: ${quantity}</p>
    <p class="total-cost">Total: ${totalItemPrice.toFixed(2)}</p>
    `;

    // Append the new item div to the selected-items container
    document.getElementById("selected-items").appendChild(itemDiv);

    // Update the total cost
    updateTotalCost(totalItemPrice);
}

// Function to update the total cost
function updateTotalCost(price) {
    // Get the current total cost
    var currentTotal = parseFloat(document.getElementById("total-cost").innerText);

    // Add the price of the selected item to the total cost
    var newTotal = currentTotal + price;

    // Update the total cost displayed on the page
    document.getElementById("total-cost").innerText = newTotal.toFixed(2);
}

// Function to initiate the payment process
function payNow() {
    // Get the total cost
    var totalCost = document.getElementById("total-cost").innerText;

    // Redirect to payment.php with the total cost appended as a query parameter
    window.location.href = "payment.php?total=" + totalCost;
}
