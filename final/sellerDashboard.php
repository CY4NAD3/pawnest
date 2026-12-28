<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/db.php";
//Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$sellerId = (int) $_SESSION["user_id"];

//Check user role
$roleQuery = "SELECT role FROM users WHERE user_id = ?";
$roleStmt = mysqli_prepare($conn, $roleQuery);
mysqli_stmt_bind_param($roleStmt, "i", $sellerId);
mysqli_stmt_execute($roleStmt);
$roleResult = mysqli_stmt_get_result($roleStmt);
$user = mysqli_fetch_assoc($roleResult);
mysqli_stmt_close($roleStmt);

if (!$user || $user["role"] !== "seller") {
    http_response_code(403);
    exit("Access denied. Seller account required.");
}

$errors = [];
$message = "";

//Get categories from database
$categories = [];
$categoryQuery = mysqli_query(
    $conn,
    "SELECT category_id, name FROM categories ORDER BY name"
);

if ($categoryQuery) {
    while ($row = mysqli_fetch_assoc($categoryQuery)) {
        $categories[] = $row;
    }
}

//Add listing
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $productName = trim($_POST["productName"] ?? "");
    $categoryId = (int) ($_POST["category"] ?? 0);
    $price = trim($_POST["price"] ?? "");

    //Product name validation
    if ($productName === "") {
        $errors["productName"] = "Product name is required.";
    } elseif (strlen($productName) > 60) {
        $errors["productName"] = "Name cannot exceed 60 characters.";
    }

    //Category validation
    $validCategory = false;

    foreach ($categories as $cat) {
        if ((int)$cat["category_id"] === $categoryId) {
            $validCategory = true;
            break;
        }
    }

    if (!$validCategory) {
        $errors["category"] = "Please select a valid category.";
    }

    //Price validation
    if ($price === "") {
        $errors["price"] = "Price is required.";
    } elseif (!is_numeric($price) || (float)$price <= 0) {
        $errors["price"] = "Enter a valid positive price.";
    }

    //Image validation
    $imagePath = "";
    $imageInfo = false;
    $image = null;

    if (
        !isset($_FILES["animalImage"]) ||
        $_FILES["animalImage"]["error"] === UPLOAD_ERR_NO_FILE
    ) {
        $errors["animalImage"] = "Please select an image.";
    } elseif ($_FILES["animalImage"]["error"] !== UPLOAD_ERR_OK) {
        $errors["animalImage"] = "There was a problem uploading the image.";
    } else {

        $image = $_FILES["animalImage"];
        $imageInfo = getimagesize($image["tmp_name"]);

        if ($imageInfo === false) {
            $errors["animalImage"] = "Please upload a valid image.";
        } elseif (
            !in_array(
                $imageInfo["mime"],
                ["image/jpeg", "image/png", "image/gif", "image/webp"],
                true
            )
        ) {
            $errors["animalImage"] = "Only JPG, PNG, GIF and WEBP are allowed.";
        } elseif ($image["size"] > 5 * 1024 * 1024) {
            $errors["animalImage"] = "Image size must not exceed 5 MB.";
        }
    }

    //Save listing if there are no errors
    if (empty($errors)) {

        $uploadDirectory = __DIR__ . "/uploads/products/";

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0775, true)
        ) {
            $errors["animalImage"] = "Could not create upload folder.";
        } else {

            $extension = match ($imageInfo["mime"]) {
                "image/jpeg" => "jpg",
                "image/png"  => "png",
                "image/gif"  => "gif",
                "image/webp" => "webp"
            };
            $fileName = bin2hex(random_bytes(16)) . "." . $extension;
            $destination = $uploadDirectory . $fileName;

            if (!move_uploaded_file($image["tmp_name"], $destination)) {
                $errors["animalImage"] = "Could not save the uploaded image.";
            } else {

                // Relative path stored in database
                $imagePath = "uploads/products/" . $fileName;

                // New listings always need admin approval
                $status = "pending";
                $productPrice = (float)$price;

                $insertQuery = "
                    INSERT INTO products
                    (seller_id, category_id, name, price, image, status)
                    VALUES (?, ?, ?, ?, ?, ?)
                ";

                $insertStmt = mysqli_prepare($conn, $insertQuery);

                if ($insertStmt) {

                    mysqli_stmt_bind_param(
                        $insertStmt,
                        "iidsss",
                        $sellerId,
                        $categoryId,
                        $productName,
                        $productPrice,
                        $imagePath,
                        $status
                    );

                    if (mysqli_stmt_execute($insertStmt)) {
                        mysqli_stmt_close($insertStmt);

                        // Prevent duplicate form submission
                        header("Location: sellerDashboard.php?saved=1");
                        exit();

                    } else {
                        $errors["database"] = "Could not save listing: " .
                            mysqli_stmt_error($insertStmt);
                        mysqli_stmt_close($insertStmt);
                        if (is_file($destination)) {
                            unlink($destination);
                        }
                    }

                } else {
                    $errors["database"] = "Could not prepare database query.";
                    if (is_file($destination)) {
                        unlink($destination);
                    }
                }
            }
        }
    }
}

if (isset($_GET["saved"]) && $_GET["saved"] === "1") {
    $message = "Listing added successfully. Waiting for admin approval.";
}

// Get this seller's listings
$listings = [];

$listQuery = "
    SELECT
        p.product_id,
        p.name,
        p.price,
        p.image,
        p.status,
        c.name AS category_name
    FROM products p
    INNER JOIN categories c
        ON p.category_id = c.category_id
    WHERE p.seller_id = ?
    ORDER BY p.created_at DESC
";

$listStmt = mysqli_prepare($conn, $listQuery);
mysqli_stmt_bind_param($listStmt, "i", $sellerId);
mysqli_stmt_execute($listStmt);
$listResult = mysqli_stmt_get_result($listStmt);

while ($row = mysqli_fetch_assoc($listResult)) {
    $listings[] = $row;
}
mysqli_stmt_close($listStmt);

// Count approved and pending listings
$activeCount = 0;
$pendingCount = 0;

foreach ($listings as $listing) {
    if (strtolower($listing["status"]) === "approved") {
        $activeCount++;
    } elseif (strtolower($listing["status"]) === "pending") {
        $pendingCount++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PawNest Seller Dashboard</title>

    <link rel="icon" href="PawNest_Assets/favicon/favicon.svg"
          type="image/svg+xml">

    <link rel="stylesheet" href="css/sellerDashboard.css">
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="logo">
            <img src="PawNest_Assets/mascots/dog-golden.png"
                 alt="PawNest Logo">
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

        <form class="logout-form" method="post" action="index.php?action=logout">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <button type="submit">Log out</button>
        </form>

    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="topbar">
            <h1 id="pageTitle">My Listings</h1>
            <div class="profile">S</div>
        </div>

        <div class="content">

            <?php if ($message !== ""): ?>
                <p class="success-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <!-- Summary Cards -->
            <div class="summary-cards">

                <div class="summary-card">
                    <p>Active listings</p>
                    <h2 id="activeCount">
                        <?php echo $activeCount; ?>
                    </h2>
                </div>

                <div class="summary-card">
                    <p>Pending approval</p>
                    <h2 id="pendingCount">
                        <?php echo $pendingCount; ?>
                    </h2>
                </div>

                <div class="summary-card">
                    <p>Sales this month</p>
                    <h2>TK 84,500</h2>
                </div>

            </div>

            <!-- My Listings -->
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

                            <?php if (empty($listings)): ?>

                                <tr>
                                    <td colspan="5">
                                        No listings found. Add your first listing.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($listings as $listing): ?>

                                    <?php
                                    $statusClass = strtolower($listing["status"]);
                                    ?>

                                    <tr>
                                        <td>
                                            <div class="product-info">

                                                <img
                                                    src="<?php echo htmlspecialchars($listing["image"]); ?>"
                                                    alt="<?php echo htmlspecialchars($listing["name"]); ?>"
                                                >

                                                <strong>
                                                    <?php echo htmlspecialchars($listing["name"]); ?>
                                                </strong>

                                            </div>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($listing["category_name"]); ?>
                                        </td>

                                        <td>
                                            TK <?php echo number_format((float)$listing["price"], 2); ?>
                                        </td>

                                        <td>
                                            <span class="status <?php echo htmlspecialchars($statusClass); ?>">
                                                <?php echo htmlspecialchars(ucfirst($listing["status"])); ?>
                                            </span>
                                        </td>

                                        <td class="actions">
                                            <button type="button" class="edit-btn" disabled>
                                                Edit
                                            </button>

                                            <span>·</span>

                                            <button type="button" class="delete-btn" disabled>
                                                Delete
                                            </button>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>
                    </table>

                </div>
            </div>

            <!-- Dashboard Page -->
            <div class="content-card other-page" id="dashboardPage">
                <h2>Dashboard Overview</h2>
                <p>Welcome to your PawNest seller dashboard.</p>
                <p>Manage your listings and track your sales.</p>
            </div>

            <!-- Orders Page -->
            <div class="content-card other-page" id="ordersPage">
                <h2>My Orders</h2>
                <p>No orders to display right now.</p>
            </div>

        </div>
    </div>
</div>

<!-- Add Listing Modal -->
<div class="modal" id="listingModal">

    <div class="modal-content">

        <div class="modal-header">
            <h2 id="modalTitle">Add Listing</h2>

            <button type="button" class="close-btn" id="closeModal">
                &times;
            </button>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form
            id="listingForm"
            method="POST"
            action="sellerDashboard.php"
            enctype="multipart/form-data"
            novalidate
        >

            <div class="form-group">
                <label for="productName">Pet / Product Name</label>

                <input
                    type="text"
                    id="productName"
                    name="productName"
                    placeholder="Enter name"
                    maxlength="60"
                >

                <span class="error" id="nameError"></span>
            </div>

            <div class="form-group">
                <label for="category">Category</label>

                <select id="category" name="category">
                    <option value="">Select category</option>

                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo (int)$cat["category_id"]; ?>">
                            <?php echo htmlspecialchars($cat["name"]); ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <span class="error" id="categoryError"></span>
            </div>

            <div class="form-group">
                <label for="animalImage">Pet / Product Picture</label>

                <input
                    type="file"
                    id="animalImage"
                    name="animalImage"
                    accept=".jpg,.jpeg,.png,.gif,.webp"
                >

                <span class="error" id="imageError"></span>

                <div class="image-preview" id="imagePreview">
                    <img id="previewImage" src="" alt="Image Preview">
                </div>
            </div>

            <div class="form-group">
                <label for="price">Price (TK)</label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    placeholder="Enter price"
                    min="0.01"
                    step="0.01"
                >

                <span class="error" id="priceError"></span>
            </div>

            <div class="form-group">
                <label for="status">Status</label>

                <input type="text" value="Pending Approval" disabled>
            </div>

            <button type="submit" class="save-btn" id="saveBtn">
                Save Listing
            </button>

        </form>

    </div>
</div>

<script src="js/sellerDashboard.js"></script>

<?php if (!empty($errors)): ?>
<script>
    document.getElementById("listingModal").classList.add("show");
</script>
<?php endif; ?>

</body>
</html>