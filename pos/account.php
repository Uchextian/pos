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
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-around align-items-center">
                        <span class="text-center">
                            <span>
                            <img src="assets/image/new-item.png" class="img-fluid ms-2" loading="lazy" height="50" width="50" alt="">
                            <p>New <br> Account</p>
                        </span>
                        </span>
                        <span class="text-center">Total <br> Account</span>
                        <h1 class="fs-3 fw-bold">25</h1>
                    </div>
                    <div class=" text-center fs-7">
                        <form action="">
                            <div class="mb-3 d-flex justify-content-around align-items-center ">
                                <label for="" class="form-label fw-bold ">Account ID</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold me-1">Username</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold me-1">Password</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold">First Name</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold me-1">Last Name</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <label for="" class="form-label fw-bold me-1">Phone</label>
                                <input type="text" class="form-control w-75">
                            </div>
                            <div class="mb-3 d-flex justify-content-around align-items-center">
                                <button class="btn btn-outline-secondary border p-2">Add Account</button>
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
                        <input class="form-control w-50" placeholder="Search name">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Account ID</th>
                                    <th>Username</th>
                                    <th>Password</th>
                                    <th>Role</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Phone</th>
                                    <th>Date_created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="itemTable">
                                <tr>
                                    <td>100730</td>
                                    <td>uchextian</td>
                                    <td>uchextian@001</td>
                                    <td>user</td>
                                    <td>Uche</td>
                                    <td>Xtian</td>
                                    <td>08139087781</td>
                                    <td>12-01-2026</td>
                                    <td>
                                        <a href="" class="btn btn-warning m-2" data-bs-toggle="modal" data-bs-target="#edit">Edit</a>
                                        <a href="" class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>100730</td>
                                    <td>uchextian</td>
                                    <td>uchextian@001</td>
                                    <td>user</td>
                                    <td>Uche</td>
                                    <td>Xtian</td>
                                    <td>08139087781</td>
                                    <td>12-01-2026</td>
                                    <td>
                                        <a href="" class="btn btn-warning m-2" data-bs-toggle="modal" data-bs-target="#edit">Edit</a>
                                        <a href="" class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>

                                <!-- Account edit modal -->
                                <div class="modal fade" id="edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">EDIT ACCOUNT</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                               <form action="">
                                                    <div class="mb-3 d-flex justify-content-around align-items-center ">
                                                        <label for="" class="form-label fw-bold ">Account ID</label>
                                                        <input type="text" class="form-control w-75">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-around align-items-center">
                                                        <label for="" class="form-label fw-bold me-1">Username</label>
                                                        <input type="text" class="form-control w-75">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-around align-items-center">
                                                        <label for="" class="form-label fw-bold me-1">Password</label>
                                                        <input type="text" class="form-control w-75">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-around align-items-center">
                                                        <label for="" class="form-label fw-bold">First Name</label>
                                                        <input type="text" class="form-control w-75">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-around align-items-center">
                                                        <label for="" class="form-label fw-bold me-1">Last Name</label>
                                                        <input type="text" class="form-control w-75">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-around align-items-center">
                                                        <label for="" class="form-label fw-bold me-1">Phone</label>
                                                        <input type="text" class="form-control w-75">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-around align-items-center">
                                                        <button class="btn btn-outline-secondary border p-2">Edit Account</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
