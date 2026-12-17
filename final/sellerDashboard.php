<?php
$errors = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = trim($_POST["productName"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $status = trim($_POST["status"] ?? "");

    //Product Name Validation
    if ($productName === "") {
        $errors["productName"] = "Pet / Product name is required.";
    }

    //Category Validation
    $validCategories = ["Dogs", "Cats", "Food", "Accessories"];

    if ($category === "") {
        $errors["category"] = "Please select a category.";
    } elseif (!in_array($category, $validCategories)) {
        $errors["category"] = "Invalid category selected.";
    }

    //Image Validation
    if (!isset($_FILES["animalImage"]) || $_FILES["animalImage"]["error"] == UPLOAD_ERR_NO_FILE) {
        $errors["animalImage"] = "Pet / Product picture is required.";
    } elseif ($_FILES["animalImage"]["error"] != UPLOAD_ERR_OK) {
        $errors["animalImage"] = "There was a problem uploading the picture.";
    } else {

        $imageSize = $_FILES["animalImage"]["size"];
        $imageInfo = getimagesize($_FILES["animalImage"]["tmp_name"]);

        if ($imageInfo === false) {
            $errors["animalImage"] = "Please upload a valid image.";
        } elseif (!in_array($imageInfo["mime"], ["image/jpeg", "image/png", "image/gif", "image/webp"])) {
            $errors["animalImage"] = "Only JPG, PNG, GIF, and WEBP images are allowed.";
        } elseif ($imageSize > 5 * 1024 * 1024) {
            $errors["animalImage"] = "Image size must not exceed 5 MB.";
        }
    }

    //Price Validation
    if ($price === "") {
        $errors["price"] = "Price is required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors["price"] = "Price must be a positive number.";
    }

    //Status Validation
    if (!in_array($status, ["Approved", "Pending"])) {
        $errors["status"] = "Please select a valid status.";
    }

    //Save data if there is no error
    if (count($errors) == 0) {
        $message = "Listing details validated successfully!";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PawNest Seller Dashboard</title>
    <link rel="icon" href="../mid/PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/sellerDashboard.css">
</head>

<body>
    <div class="container">

        <div class="sidebar">
            <div class="logo">
                <img src="../mid/PawNest_Assets/mascots/dog-golden.png" alt="PawNest Logo">
                <h2>PawNest</h2>
            </div>

            <p class="sidebar-title">SELLER</p>

            <nav>
                <a href="#" class="nav-link" data-page="dashboard">
                    <span class="nav-icon"></span>
                    Dashboard
                </a>

                <a href="#" class="nav-link active" data-page="listings">
                    <span class="nav-icon"></span>
                    My listings
                </a>

                <a href="#" class="nav-link" data-page="add">
                    <span class="nav-icon"></span>
                    Add listings
                </a>

                <a href="#" class="nav-link" data-page="orders">
                    <span class="nav-icon"></span>
                    Orders
                </a>
            </nav>
        </div>

        <div class="main-content">

            <div class="topbar">
                <h1 id="pageTitle">Seller Dashboard</h1>
                <div class="profile">S</div>
            </div>

            <div class="content">

                <div class="summary-cards">
                    <div class="summary-card">
                        <p>Active listings</p>
                        <h2 id="activeCount">12</h2>
                    </div>

                    <div class="summary-card">
                        <p>Pending approval</p>
                        <h2 id="pendingCount">3</h2>
                    </div>

                    <div class="summary-card">
                        <p>Sales this month</p>
                        <h2>TK 84,500</h2>
                    </div>
                </div>

                <div class="content-card" id="listingsPage">
                    <div class="section-header">
                        <h2>My listings</h2>

                        <button type="button" class="add-btn" id="addBtn">
                            + Add listing
                        </button>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>PET / PRODUCT</th>
                                    <th>CATEGORY</th>
                                    <th>PRICE</th>
                                    <th>STATUS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>

                            <tbody id="listingTable">

                                <tr>
                                    <td>
                                        <div class="product-info">
                                            <strong>Golden Pup</strong>
                                        </div>
                                    </td>
                                    <td>Dogs</td>
                                    <td>TK 25,000</td>
                                    <td>
                                        <span class="status approved">Approved</span>
                                    </td>
                                    <td class="actions">
                                        <button type="button" class="edit-btn">Edit</button>
                                        <span>.</span>
                                        <button type="button" class="delete-btn">Delete</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Misty</strong></td>
                                    <td>Cats</td>
                                    <td>TK 18,000</td>
                                    <td>
                                        <span class="status approved">Approved</span>
                                    </td>
                                    <td class="actions">
                                        <button type="button" class="edit-btn">Edit</button>
                                        <span>.</span>
                                        <button type="button" class="delete-btn">Delete</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Dog Food 5kg</strong></td>
                                    <td>Food</td>
                                    <td>TK 2,400</td>
                                    <td>
                                        <span class="status pending">Pending</span>
                                    </td>
                                    <td class="actions">
                                        <button type="button" class="edit-btn">Edit</button>
                                        <span>.</span>
                                        <button type="button" class="delete-btn">Delete</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Chew Ball Set</strong></td>
                                    <td>Accessories</td>
                                    <td>TK 450</td>
                                    <td>
                                        <span class="status approved">Approved</span>
                                    </td>
                                    <td class="actions">
                                        <button type="button" class="edit-btn">Edit</button>
                                        <span>.</span>
                                        <button type="button" class="delete-btn">Delete</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Ginger</strong></td>
                                    <td>Cats</td>
                                    <td>TK 9,000</td>
                                    <td>
                                        <span class="status pending">Pending</span>
                                    </td>
                                    <td class="actions">
                                        <button type="button" class="edit-btn">Edit</button>
                                        <span>.</span>
                                        <button type="button" class="delete-btn">Delete</button>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="content-card other-page" id="dashboardPage">
                    <h2>Dashboard Overview</h2>
                    <p>Welcome to your PawNest seller dashboard.</p>
                    <p>Manage your listings and track your sales</p>
                </div>

                <div class="content-card other-page" id="ordersPage">
                    <h2>My Orders</h2>
                    <p>No orders to display right now.</p>
                </div>

            </div>
        </div>
    </div>

    <div class="modal" id="listingModal">

        <div class="modal-content">

            <div class="modal-header">
                <h2 id="modalTitle">Add Listing</h2>

                <button type="button" class="close-btn" id="closeModal">
                    &times;
                </button>
            </div>

            <?php

            if ($message !== "") {
                echo "<p><b>" . htmlspecialchars($message) . "</b></p>";
            }

            if (count($errors) > 0) {
                echo "<h3>Validation Errors</h3>";

                foreach ($errors as $error) {
                    echo "<p>" . htmlspecialchars($error) . "</p>";
                }
            }

            ?>

            <form id="listingForm" method="POST" action="" enctype="multipart/form-data" novalidate>

                <div class="form-group">
                    <label for="productName">Pet / Product Name</label>
                    <input type="text" id="productName" name="productName" placeholder="Enter name">
                    <span class="error" id="nameError"></span>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>

                    <select id="category" name="category">
                        <option value="">Select category</option>
                        <option value="Dogs">Dogs</option>
                        <option value="Cats">Cats</option>
                        <option value="Food">Food</option>
                        <option value="Accessories">Accessories</option>
                    </select>

                    <span class="error" id="categoryError"></span>
                </div>

                <div class="form-group">
                    <label for="animalImage">Pet / Product Picture</label>
                    <input type="file" id="animalImage" name="animalImage" accept="image/*">
                    <span class="error" id="imageError"></span>

                    <div class="image-preview" id="imagePreview">
                        <img id="previewImage" src="" alt="Animal Preview">
                    </div>
                </div>

                <div class="form-group">
                    <label for="price">Price (TK)</label>
                    <input type="number" id="price" name="price" placeholder="Enter price" min="1">
                    <span class="error" id="priceError"></span>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>

                    <select id="status" name="status">
                        <option value="Approved">Approved</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>

                <button type="submit" class="save-btn" id="saveBtn">
                    Save Listing
                </button>

            </form>
        </div>
    </div>

    <script src="../mid/js/sellerDashboard.js"></script>

</body>
</html>