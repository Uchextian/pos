<?php

require "header.php";

session_start();

require "navbar.php";

?>


<body>
<!-- MAIN -->
<div class="container-fluid mt-4">
    <div class="row justify-content-between">

        <!-- LEFT FORM -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="my-5">
                        <form action="">
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold">Item Code</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold">Item</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold">Category</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold">Current Stock</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold">Add Stock</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-center align-items-center">
                                <button class="btn btn btn-outline-primary border p-4 me-2">Add Stock</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT TABLE -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <input class="form-control w-50" placeholder="Search Description">
                        <select class="form-select w-25">
                            <option>Search by category</option>
                            <option>Bread</option>
                            <option>Drinks</option>
                        </select>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Stocks</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>100730</td>
                                    <td>A & W</td>
                                    <td>Root beer</td>
                                    <td>Soft Drinks</td>
                                </tr>
                                <tr>
                                    <td>100120</td>
                                    <td>Brownies</td>
                                    <td>Chocolate brownies</td>
                                    <td>Bread</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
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
