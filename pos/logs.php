<?php

require "header.php";

session_start();

require "navbar.php";

?>


<body>
<!-- MAIN -->
<div class="container-fluid mt-4 d-flex justify-content-center align-items-center">
    <div class="row justify-content-around align-items-center mt-5">

        <!-- Logs-->
        <div class="col-lg-3">
            <button class="p-4 btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ItemLog">ITEMS LOG HISTORY</button>
        </div>
        <div class="col-lg-3">
           <button class="p-4 btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#StockLog">STOCKS LOG HISTORY</button> 
        </div>
        <div class="col-lg-3">
            <button class="p-4 btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#AccountLog">ACCOUNTS LOG HISTORY</button>
        </div>
        <div class="col-lg-3">
            <button class="p-4 btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#LoginLog">LOGIN <br> HISTORY</button>
        </div>

    </div>
    <!-- All Log Modal -->

    <!-- Item log modal -->
     <div class="modal fade" id="ItemLog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">ITEMS LOG HISTORY</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Item</th>
                                    <th>Date and Time</th>
                                    <th>Action History</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>Bread</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>Add</td>
                                </tr>
                                <tr>
                                    <td>Bread</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>Edit</td>
                                </tr>
                                <tr>
                                    <td>Bread</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>Delete</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="p-4 btn btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- stock log modal -->
     <div class="modal fade" id="StockLog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">STOCKS LOG HISTORY</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Item</th>
                                    <th>Stock Added</th>
                                    <th>Date Added</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>Bread</td>
                                    <td>200</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                </tr>
                                <tr>
                                    <td>Bread</td>
                                    <td>200</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                </tr>
                                <tr>
                                    <td>Bread</td>
                                    <td>200</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="p-4 btn btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- account log modal -->
     <div class="modal fade" id="AccountLog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">ACCOUNTS LOG HISTORY</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Username</th>
                                    <th>Date and Time</th>
                                    <th>Action History</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>uchextian</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>add</td>
                                </tr>
                                <tr>
                                    <td>uchextian</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>edit</td>
                                </tr>
                                <tr>
                                    <td>uchextian</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                    <td>delete</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="p-4 btn btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- login history modal -->
     <div class="modal fade" id="LoginLog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">LOGIN HISTORY</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>uchextian</td>
                                    <td>user</td>
                                    <td>08:45am Tuesday,22 Dece 2025</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                </tr>
                                <tr>
                                    <td>uchextian</td>
                                    <td>admin</td>
                                    <td>08:45am Tuesday,22 Dece 2025</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                </tr>
                                <tr>
                                    <td>uchextian</td>
                                    <td>user</td>
                                    <td>08:45am Tuesday,22 Dece 2025</td>
                                    <td>08:45pm Tuesday,22 Dece 2025</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="p-4 btn btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- All Log Modal Ends Here -->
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
