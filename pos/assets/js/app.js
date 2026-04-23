// DAILY MONTHLY YEARLY FILTER
function toggleFilter() {
    document.getElementById('dayField').style.display = 'none';
    document.getElementById('monthField').style.display = 'none';
    document.getElementById('yearField').style.display = 'none';

    const type = document.querySelector('[name="filter_type"]').value;

    if (type === 'day') document.getElementById('dayField').style.display = 'block';
    if (type === 'month') document.getElementById('monthField').style.display = 'block';
    if (type === 'year') document.getElementById('yearField').style.display = 'block';
}

function filterSales() {
    const formData = new FormData(document.getElementById('filterForm'));

    fetch("filter_sales.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("salesTable").innerHTML = data;
    });
}




// POS
    let items = [
    { code: "BR001", name: "Bread", price: 500, stock: 120 },
    { code: "CK002", name: "Cake", price: 3500, stock: 25 },
    { code: "DN003", name: "Doughnut", price: 300, stock: 200 },
    { code: "PN004", name: "Pancake", price: 800, stock: 60 }
];

const searchInput = document.getElementById("searchItem");
const itemCode = document.getElementById("itemCode");
const itemName = document.getElementById("itemName");
const priceInput = document.getElementById("price");
const stockInput = document.getElementById("stock");
const qtyInput = document.getElementById("quantity");
const totalInput = document.getElementById("total");
const amountDueEl = document.getElementById("amountDue");
const cartTable = document.getElementById("cartTable");

let cart = [];
let selectedItem = null;
let amountDue = 0;


/* 🔍 SEARCH AS YOU TYPE */
searchInput.addEventListener("keyup", () => {
    const keyword = searchInput.value.toLowerCase();

    selectedItem = items.find(item =>
        item.name.toLowerCase().includes(keyword)
    );

    if (!selectedItem) return;

    itemCode.value = selectedItem.code;
    itemName.value = selectedItem.name;
    priceInput.value = selectedItem.price;
    stockInput.value = selectedItem.stock;

    calculateTotal();
});

/* 🔢 QUANTITY CHANGE */
qtyInput.addEventListener("input", calculateTotal);

/* 🧮 CALCULATE TOTAL */
function calculateTotal() {
    if (!selectedItem) return;

    let qty = parseInt(qtyInput.value) || 1;

    if (qty > selectedItem.stock) {
        alert("Not enough stock available!");
        qty = selectedItem.stock;
        qtyInput.value = qty;
    }

    const total = qty * selectedItem.price;
    totalInput.value = total;
}


function addToCart() {
    if (!selectedItem) {
        alert("Select an item first");
        return;
    }

    const qty = parseInt(quantity.value);
    if (qty <= 0 || qty > selectedItem.stock) {
        alert("Invalid quantity");
        return;
    }

    const total = qty * selectedItem.price;

    cart.push({
        code: selectedItem.item_code,
        name: selectedItem.item_name,
        qty: qty,
        price: selectedItem.price,
        total: total
    });

    // Update stock
    selectedItem.stock -= qty;
    stock.value = selectedItem.stock;

    amountDue += total;
    document.getElementById("amountDue").innerText = amountDue.toLocaleString();

    renderCart();
     //Reset fields
    searchInput.value = "";
    itemCode.value = "";
    itemName.value = "";
    priceInput.value = "";
    stockInput.value = "";
    qtyInput.value = 1;
    totalInput.value = "";
}


function renderCart() {
    const table = document.getElementById("cartTable");
    table.innerHTML = "";

    cart.forEach((item, index) => {
        table.innerHTML += `
        <tr>
            <td>TRX-${Date.now()}</td>
            <td>${new Date().toLocaleDateString()}</td>
            <td>${item.code}</td>
            <td>${item.name}</td>
            <td>${item.qty}</td>
            <td>${item.price}</td>
            <td>${item.total}</td>
            <td>
                <button class="btn btn-danger btn-sm"
                    onclick="removeFromCart(${index})">
                    Remove
                </button>
            </td>
        </tr>
        `;
    });
}


function removeFromCart(index) {
    const item = cart[index];

    // Restore stock
    const originalItem = items.find(i => i.item_code === item.code);
    if (originalItem) {
        originalItem.stock += item.qty;
    }

    amountDue -= item.total;
    cart.splice(index, 1);

    document.getElementById("amountDue").innerText = amountDue.toLocaleString();
    renderCart();
}

//CALCULATE CHANGE (LIVE)
document.getElementById("amountPaid").addEventListener("input", function () {
    const paid = parseFloat(this.value) || 0;
    const change = paid - amountDue;

    document.getElementById("change").value =
        change >= 0 ? change.toLocaleString() : "0";
});

//process payment
function finishSale() {
    const paid = parseFloat(document.getElementById("amountPaid").value);

    if (cart.length === 0) {
        alert("Cart is empty");
        return;
    }

    if (isNaN(paid) || paid < amountDue) {
        alert("Insufficient payment");
        return;
    }

    alert("Payment successful!");

    // OPTIONAL: Save to database via AJAX here

    resetPOS();
}

//reste aftr payment
function resetPOS() {
    cart = [];
    amountDue = 0;

    document.getElementById("cartTable").innerHTML = "";
    document.getElementById("amountDue").innerText = "0";
    document.getElementById("amountPaid").value = "";
    document.getElementById("change").value = "";

    resetInputs();
}

//pos ends here





//php filter
// require "db.php";

// $sql = "SELECT * FROM sales WHERE 1=1";
// $params = [];
// $types = "";

// if ($_POST['filter_type'] === 'day' && !empty($_POST['day'])) {
//     $sql .= " AND DATE(sale_date) = ?";
//     $params[] = $_POST['day'];
//     $types .= "s";
// }

// if ($_POST['filter_type'] === 'month' && !empty($_POST['month'])) {
//     [$year, $month] = explode('-', $_POST['month']);
//     $sql .= " AND YEAR(sale_date) = ? AND MONTH(sale_date) = ?";
//     $params[] = $year;
//     $params[] = $month;
//     $types .= "ii";
// }

// if ($_POST['filter_type'] === 'year' && !empty($_POST['year'])) {
//     $sql .= " AND YEAR(sale_date) = ?";
//     $params[] = $_POST['year'];
//     $types .= "i";
// }

// $sql .= " ORDER BY sale_date DESC";

// $stmt = $conn->prepare($sql);

// if (!empty($params)) {
//     $stmt->bind_param($types, ...$params);
// }

// $stmt->execute();
// $result = $stmt->get_result();

// while ($row = $result->fetch_assoc()) {
//     echo "<tr>
//         <td>{$row['invoice_no']}</td>
//         <td>{$row['total_amount']}</td>
//         <td>{$row['sale_date']}</td>
//     </tr>";
// }
