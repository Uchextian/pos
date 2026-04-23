<?php

require "header.php";

session_start();

require "navbar.php";

?>


<body>
<!-- MAIN -->
<div class="container-fluid mt-4">
    <div class="row justify-content-center">

        <!-- SALES TABLE -->
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="row justify-content-between align-items-center mb-1 container">
                        <div class="col-lg-8 d-flex align-items-center ">
                            <button class="btn btn-outline-primary border-0 mb-2" data-bs-toggle="modal" data-bs-target="#SummarySales"><i class="bi bi-file-spreadsheet"></i><p>Summary of Sales</p></button>
                            <button class="btn btn-outline-primary border-0 mb-2" data-bs-toggle="modal" data-bs-target="#DailySales"><i class="bi bi-clock-history"></i><p>Daily Sales</p></button>
                            <button class="btn btn-outline-primary border-0 mb-2" data-bs-toggle="modal" data-bs-target="#MonthlySales"><i class="bi bi-calendar-month"></i><p>Monthly Sales</p></button>
                            <button class="btn btn-outline-primary border-0" data-bs-toggle="modal" data-bs-target="#YearlySales"><i class="bi bi-calendar"></i><p>Annually Sales</p></button> 
                        </div>
                        <div class="mb-3 col-lg-4 d-flex justify-content-end align-items-center">
                            <button class="btn btn btn-outline-primary border me-2 p-3">Export</button>
                            <button class="btn btn-outline-warning border ">Clear <br> Transaction</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stocks</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>100730</td>
                                    <td>A & W</td>
                                    <td>Root beer</td>
                                    <td>Soft Drinks</td>
                                    <td>58</td>
                                    <td>98</td>
                                </tr>
                                <tr>
                                    <td>100120</td>
                                    <td>Brownies</td>
                                    <td>Chocolate brownies</td>
                                    <td>Bread</td>
                                    <td>3</td>
                                    <td>296</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Search -->
                         <div class="d-flex justify-content-center align-items-center my-3">
                            <input type="text" name="" class="form-control w-25" id="" disabled>
                             <button class="btn btn-outline-primary mx-2"><span>Search by day</span></button>
                             <button class="btn btn-outline-primary"><span>Search by month</span></button>
                             <button class="btn btn-outline-primary mx-2"><span>Search by year</span></button>
                             <button class="btn btn-outline-warning"><span>Clear</span></button>
                         </div>
                    </div>

                </div>
            </div>

            <!-- Summary sales modal -->
             <div class="modal fade" id="SummarySales" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Summary of Sales</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Item</th>
                                    <th>Item price</th>
                                    <th>Item sold</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>100730</td>
                                    <td>A & W</td>
                                    <td>$100</td>
                                    <td>100</td>
                                    <td>$1000</td>
                                </tr>
                                <tr>
                                    <td>100730</td>
                                    <td>A & W</td>
                                    <td>$100</td>
                                    <td>200</td>
                                    <td>$1000</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Search -->
                         <div class="d-flex justify-content-center align-items-center my-3 w-100">
                            <button class="btn btn btn-outline-primary border p-4">Export</button>
                            <button class="btn btn-outline-warning border mx-2 p-4">Back</button>
                            <form id="filterForm" class="row g-2 mx-4">
                                <div class="col-md-10">
                                    <select name="filter_type" class="form-select" onchange="toggleFilter()">
                                        <option value="">Search by</option>
                                        <option value="day">Day</option>
                                        <option value="month">Month</option>
                                        <option value="year">Year</option>
                                    </select>
                                </div>

                                <div class="col-md-3" id="dayField" style="display:none">
                                    <input type="date" name="day" class="form-control">
                                </div>

                                <div class="col-md-3" id="monthField" style="display:none">
                                    <input type="month" name="month" class="form-control">
                                </div>

                                <div class="col-md-3" id="yearField" style="display:none">
                                    <select name="year" class="form-select">
                                        <?php
                                        for ($y = date('Y'); $y >= 2020; $y--) {
                                            echo "<option value='$y'>$y</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <button type="button" onclick="filterSales()" class="btn btn-primary">
                                        Search
                                    </button>
                                </div>
                            </form>
                             <button class="btn btn-outline-warning"><span>Clear</span></button>
                         </div>
                    </div>
                    </div>
                    </div>
                </div>
            </div>

            <!-- Summary daily sales modal -->
             <div class="modal fade" id="DailySales" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Summary of daily Sales</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center">List of sales for: <span class="fw-bold fs-4">22 December 2025</span></p>
                        <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Transaction Code</th>
                                    <th>Transaction Date</th>
                                    <th>Item Code</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>100730</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>100010</td>
                                    <td>Bread</td>
                                    <td>10</td>
                                    <td>$100</td>
                                    <td>$1000</td>
                                </tr>
                                <tr>
                                    <td>100730</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>100010</td>
                                    <td>Bread</td>
                                    <td>10</td>
                                    <td>$100</td>
                                    <td>$1000</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Search -->
                         <div class="d-flex flex-wrap justify-content-around align-items-center my-3 container">
                            <div>
                                <button class="btn btn btn-outline-primary border p-4">Export</button>
                                <button class="btn btn-outline-warning border my-2 mx-2 p-4">Back</button>
                            </div>
                            <div class="d-flex justify-content-around align-items-end me-3">
                                <span>Total Transaction:</span>
                                <div class="px-5 py-3 border border-secondary ms-2">4</div>
                            </div>
                            <div class="d-flex justify-content-around align-items-end">
                                <span>Total Daily Sales: </span>
                                <div class="px-5 py-3 border border-secondary ms-2">66</div>
                            </div>
                         </div>
                    </div>
                    </div>
                    </div>
                </div>
            </div>

            <!-- Summary monthly sales modal -->
             <div class="modal fade" id="MonthlySales" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Summary of monthly Sales</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center">List of sales for: <span class="fw-bold fs-4">December 2025</span></p>
                        <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Transaction Code</th>
                                    <th>Transaction Date</th>
                                    <th>Item Code</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>100730</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>100010</td>
                                    <td>Bread</td>
                                    <td>10</td>
                                    <td>$100</td>
                                    <td>$1000</td>
                                </tr>
                                <tr>
                                    <td>100730</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>100010</td>
                                    <td>Bread</td>
                                    <td>10</td>
                                    <td>$100</td>
                                    <td>$1000</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Search -->
                         <div class="d-flex flex-wrap justify-content-around align-items-center my-3 container">
                            <div>
                                <button class="btn btn btn-outline-primary border p-4">Export</button>
                                <button class="btn btn-outline-warning border my-2 mx-2 p-4">Back</button>
                            </div>
                            <div class="d-flex justify-content-around align-items-end me-3">
                                <span>Total Transaction:</span>
                                <div class="px-5 py-3 border border-secondary ms-2">4</div>
                            </div>
                            <div class="d-flex justify-content-around align-items-end">
                                <span>Total Monthly Sales: </span>
                                <div class="px-5 py-3 border border-secondary ms-2">66</div>
                            </div>
                         </div>
                    </div>
                    </div>
                    </div>
                </div>
            </div>

            <!-- Summary yearly sales modal -->
             <div class="modal fade" id="YearlySales" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Summary of yearly Sales</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center">List of sales for: <span class="fw-bold fs-4">2025</span></p>
                        <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Transaction Code</th>
                                    <th>Transaction Date</th>
                                    <th>Item Code</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>100730</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>100010</td>
                                    <td>Bread</td>
                                    <td>10</td>
                                    <td>$100</td>
                                    <td>$1000</td>
                                </tr>
                                <tr>
                                    <td>100730</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>100010</td>
                                    <td>Bread</td>
                                    <td>10</td>
                                    <td>$100</td>
                                    <td>$1000</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Search -->
                         <div class="d-flex flex-wrap justify-content-around align-items-center my-3 container">
                            <div>
                                <button class="btn btn btn-outline-primary border p-4">Export</button>
                                <button class="btn btn-outline-warning border my-2 mx-2 p-4">Back</button>
                            </div>
                            <div class="d-flex justify-content-around align-items-end me-3">
                                <span>Total Transaction:</span>
                                <div class="px-5 py-3 border border-secondary ms-2">4</div>
                            </div>
                            <div class="d-flex justify-content-around align-items-end">
                                <span>Total Yearly Sales: </span>
                                <div class="px-5 py-3 border border-secondary ms-2">66</div>
                            </div>
                         </div>
                    </div>
                    </div>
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
