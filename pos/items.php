<?php

require "header.php";
$msg = "";

session_start();

require "navbar.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addItem'])) {

    // Trim & sanitize input
    $itemCode = trim($_POST['itemCode'] ?? '');
    $itemName = trim($_POST['itemName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categories = trim($_POST['categories'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');

    // Basic validation
    if ($itemCode === '') {
        $msg = "<div class='alert alert-danger'>Item code is required</div>";
    }

    if ($itemName === '') {
        $msg = "<div class='alert alert-danger'>Item name is required</div>";
    }

    if ($description === '') {
        $msg = "<div class='alert alert-danger'>Description is required</div>";
    }

    if ($categories === '') {
        $msg = "<div class='alert alert-danger'>Category is required</div>";
    }

    // Numeric validation
    if ($price === '' || !is_numeric($price) || $price <= 0) {
        $msg = "<div class='alert alert-danger'>Price must be a valid positive number</div>";
    }

    if ($stock === '' || !ctype_digit($stock) || $stock < 0) {
        $msg = "<div class='alert alert-danger'>Stock must be a valid non-negative integer</div>";
    }

   

    // Prepared statement (SQL Injection safe)
    $stmt = $conn->prepare(
        "INSERT INTO items (itemCode, itemName, description, categories, price, stock) VALUES (?, ?, ?, ?, ?, ?)"
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Item successfully added";
        header("Location: items.php");
        exit;
    }


    $stmt->bind_param("ssssss", $itemCode, $itemName, $description, $categories, $price, $stock);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Item successfully added</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Item not successfully added</div>";
    }

    $stmt->close();
}

//SELECT ITEMS
$select_item = "SELECT * FROM items";
$select_item_exc = mysqli_query($conn, $select_item);

//count item in table
$count = "
    SELECT 
        (SELECT COUNT(*) FROM items) AS item
";
$count_exc = mysqli_query($conn, $count);
$row = mysqli_fetch_assoc($count_exc);

$item = $row['item'];

/** Edit Item **/
if (isset($_POST['edit'])) {

    // Sanitize & validate inputs
    $id          = (int) ($_POST['id'] ?? 0);
    $itemCode    = trim($_POST['itemCode'] ?? '');
    $itemName    = trim($_POST['itemName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categories  = trim($_POST['categories'] ?? '');
    $price       = $_POST['price'] ?? '';
    $stock       = $_POST['stock'] ?? '';

    // Validation
    if (
        $id <= 0 || empty($itemCode) || empty($itemName) ||
        empty($categories) || empty($price) || empty($stock)
    ) {
        $msg = "<div class='alert alert-danger'>Please fill all required fields correctly.</div>";
    } else {

        // Prepare SQL
        $sql = "UPDATE items 
                SET itemCode = ?, itemName = ?, description = ?, categories = ?, price = ?, stock = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            // Bind parameters
            mysqli_stmt_bind_param(
                $stmt,
                "ssssddi",   // s=string, d=double, i=integer
                $itemCode,
                $itemName,
                $description,
                $categories,
                $price,
                $stock,
                $id
            );

            // ✅ EXECUTE STATEMENT
            if (mysqli_stmt_execute($stmt)) {
                $msg = "<div class='alert alert-success'>Item updated successfully.</div>";
            } else {
                $msg = "<div class='alert alert-danger'>Update failed: " . mysqli_stmt_error($stmt) . "</div>";
            }

            mysqli_stmt_close($stmt);

        } else {
            $msg = "<div class='alert alert-danger'>Statement preparation failed.</div>";
        }
    }
}


?>


<body>
<!-- MAIN -->
<div class="container-fluid mt-4">
    <div class="row justify-content-between">

    <!-- LEFT FORM -->
    <div class="col-lg-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-around align-items-center">
                    <span class="text-center">
                        <span>
                        <img src="assets/image/new-item.png" class="img-fluid ms-2" loading="lazy" height="50" width="50" alt="">
                        <p>New Item</p>
                    </span>
                    </span>
                    <span>Total Item</span>
                    <h1 class="fs-1 fw-bold"> <?= $item ?></h1>
                </div>
                <div class=" text-center fs-7">
                    <form action="" method="post">
                        <div> <?= $msg ?> </div>
                        <div class="mb-3 d-flex justify-content-around align-items-center">
                            <label for="" class="form-label fw-bold">Item Code</label>
                            <input type="text" name="itemCode" class="form-control w-75" required>
                        </div>
                        <div class="mb-3 d-flex justify-content-around align-items-center">
                            <label for="" class="form-label fw-bold me-1">Item Name</label>
                            <input type="text" name="itemName" class="form-control w-75" required>
                        </div>
                        <div class="mb-3 d-flex justify-content-around align-items-center">
                            <label for="" class="form-label fw-bold me-1">Description</label>
                            <input type="text" name="description" class="form-control w-75" required>
                        </div>
                        <div class="mb-3 d-flex justify-content-around align-items-center">
                            <label for="" class="form-label fw-bold">Category</label>
                            <input type="text" name="categories" class="form-control w-75" required>
                        </div>
                        <div class="mb-3 d-flex justify-content-around align-items-center">
                            <label for="" class="form-label fw-bold">Price</label>
                            <input type="text" name="price" class="form-control w-75" required>
                        </div>
                        <div class="mb-3 d-flex justify-content-around align-items-center">
                            <label for="" class="form-label fw-bold">Stock</label>
                            <input type="text" name="stock" class="form-control w-75" required>
                        </div>
                        <div class="mb-3 d-flex justify-content-around align-items-center">
                            <button class="btn btn-outline-secondary border p-4" name="addItem">Add Item</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT TABLE -->
    <div class="col-lg-9">
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <input id="searchInput" class="form-control w-50" placeholder="Search item">
                </div>

                <div class="table-responsive table-scroll">
                    <table class="table table-striped table-hover align-middle mb-0" id="itemTable">
                        <thead class="table-secondary">
                            <tr>
                                <th>Item Code</th>
                                <th>Item Name</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stocks</th>
                                <th>Date_added</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
        
                                while ($row = mysqli_fetch_assoc($select_item_exc)) {  $row['id']; 

                            ?>
                            <tr>
                                <td> <?= $row['itemCode'] ?> </td>
                                <td> <?= $row['itemName'] ?> </td>
                                <td> <?= $row['description'] ?> </td>
                                <td> <?= $row['categories'] ?> </td>
                                <td> <?= $row['price'] ?> </td>
                                <td> <?= $row['stock'] ?> </td>
                                <td> <?= $row['date_created'] ?> </td>
                                <td>
                                    <a href="" class="btn btn-warning m-2" data-bs-toggle="modal" data-bs-target="#editItem<?= $row['id'] ?>">Edit</a>
                                    <a href="" class="btn btn-danger">Delete</a>
                                </td>
                            </tr>

                                <!-- Item edit modal -->
                            <div class="modal fade" id="editItem<?= $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">EDIT ITEM</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="" method="post">
                                                <input type="hidden" name="id" value="<?= $row['id']; ?>">


                                                <div class="mb-3">
                                                    <!-- Hidden ID -->
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                </div>
                                                <div class="mb-3 d-flex justify-content-around align-items-center">
                                                    <label for="" class="form-label fw-bold">itemCode</label>
                                                    <input type="text" name="itemCode" class="form-control w-75" value="<?= $row['itemCode'] ?>">
                                                </div>
                                                <div class="mb-3 d-flex justify-content-around align-items-center">
                                                    <label for="" class="form-label fw-bold me-1">Item Name</label>
                                                    <input type="text" name="itemName" class="form-control w-75" value="<?= $row['itemName'] ?>">
                                                </div>
                                                <div class="mb-3 d-flex justify-content-around align-items-center">
                                                    <label for="" class="form-label fw-bold me-1">Description</label>
                                                    <input type="text" name="description" class="form-control w-75" value="<?= $row['description'] ?>">
                                                </div>
                                                <div class="mb-3 d-flex justify-content-around align-items-center">
                                                    <label for="" class="form-label fw-bold">Category</label>
                                                    <input type="text" name="categories" class="form-control w-75" value="<?= $row['categories'] ?>">
                                                </div>
                                                <div class="mb-3 d-flex justify-content-around align-items-center">
                                                    <label for="" class="form-label fw-bold">Price</label>
                                                    <input type="text" name="price" class="form-control w-75" value="<?= $row['price'] ?>">
                                                </div>
                                                <div class="mb-3 d-flex justify-content-around align-items-center">
                                                    <label for="" class="form-label fw-bold">Stock</label>
                                                    <input type="text" name="stock" class="form-control w-75" value="<?= $row['stock'] ?>">
                                                </div>
                                                <div class="mb-3 d-flex justify-content-around align-items-center">
                                                    <button class="btn btn-primary border" name="edit">Edit Item</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </tbody>
                    </table>
                    <h1 id="notFound" class="text-center alert alert-danger my-2">Not Found</h1>
                </div>

            </div>
        </div>
    </div>

    </div>
</div>
<script>
    // item search and category
document.getElementById("searchInput").addEventListener("keyup", function() {
    itemTable();
});

function itemTable() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toUpperCase();
    const table = document.getElementById("itemTable");
    const rows = table.getElementsByTagName("tr");
    const notFound = document.getElementById("notFound");
    var hasResult = false;

    // LOOP THROUGH ALL ROWS EXCEPT THE HEADER
    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName("td");
        let found = false;

        // LOOP THROUGH ALL CELLS WITHIN THE ROWS
        for (let j = 0; j < cells.length; j++) {
            const cellText = cells[j].textContent || cells[j].innerText;
            if (cellText.toUpperCase().indexOf(filter) > -1) {
                found = true;
                hasResult = true;
                break;
            }
            
        }
        rows[i].style.display = found ? "" : "none";
        
    }
    // display not found message
    (!hasResult) ? notFound.style.display = "block" : notFound.style.display = "none";

}
</script>
<!-- Admin Help Modal -->
         <div class="modal fade" id="AdminHelp" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Help</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Welcome to DIGITX4 CODES Inventory System!, Help are some reminder to help <br> you use the system properly</p>

                    <ol>
                        <li>Item code, Transaction code and Category code, are automatically generated.</li>
                        <li>Use the updates stocks menu to updates the stock of an item</li>
                        <li>Don't add duplicate item description, username, category name or it will cause an error</li>
                        <li>Use the sales menu to view all transaction of digitx4 codes</li>
                        <li>Use the account menu to view and create account</li>
                        <li>Use the export button in item and sales menu to export the file in microSoft Excel</li>
                        <li>Use the item menu to view and add item</li>
                        <li>Username, Password, First Name and Last Name are alpha numeric and must be at least 20 character</li>
                    </ol>
                    <p>Develop by: DIGITX4 CODES</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</php>
