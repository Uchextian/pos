<?php

require "header.php";

session_start();

require "navbar.php";

?>


<body>
<!-- MAIN -->
 <!-- POS TABLE -->
<div class="container mt-3">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Transaction Code</th>
                    <th>Date</th>
                    <th>Item Code</th>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="cartTable" class="table-group-divider"></tbody>
        </table>
    </div>

    <!-- FORM -->
    <div class="row container">
        <div class="col-md-4">
            <label>Search Item</label>
            <input type="text"  id="searchItem" class="form-control">

            <label>Item Code</label>
            <input type="text" name="itemCode" id="itemCode" class="form-control" readonly>

            <label>Item</label>
            <input type="text" name="itemName" id="itemName" class="form-control" readonly>

            <label>Price</label>
            <input type="number" name="price" id="price" class="form-control" readonly>

            <label>Stock</label>
            <input type="number" name="stock" id="stock" class="form-control" readonly>
        </div>

        <div class="col-md-4">
            <label>Quantity</label>
            <input type="number" name="quantity" id="quantity" value="1" class="form-control">

            <label>Total</label>
            <input type="number" name="total" id="total" class="form-control" readonly>

            <button onclick="addToCart()" name="pos" class="btn btn-success mt-3">Add to Cart</button>
        </div>

        <div class="col-md-4 text-center mt-1">
            <div class="p-4 border text-center">
                <h4>Amount Due</h4>
                <h1 id="amountDue">0</h1>
            </div>
            
            <div class="mt-3">
                <select class="form-select" name="mode" id="mode">
                  <option>Cash</option>
                  <option>POS</option>
                  <option>Transfer</option>
                </select>
                <label>Amount Paid</label>
                <input type="number" id="amountPaid" class="form-control">

                <label class="mt-2">Change</label>
                <input type="text" id="change" class="form-control" readonly>
            </div>
            <button onclick="finishSale()" class="btn btn-primary mt-3 w-100" name="process">
                 Process Payment
            </button>
        </div>

        </div> 
    </div>
</div>

<script>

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
                    <p>Welcome to DIGITX4 CODES Inventory System!, Help are some reminder to help <br> you use the system properly user</p>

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
