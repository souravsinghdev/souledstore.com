<?php
include 'common/connect.php';
session_start();

/* ===============================
   USER IDENTIFICATION
================================= */
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$ip_address = $_SERVER['REMOTE_ADDR'];

/* ===============================
   INSERT INTO WISHLIST
================================= */
if (isset($_GET['product_id'])) {

    $product_id = (int) $_GET['product_id'];

    // SINGLE query to check wishlist
    $check_sql = "
        SELECT wishlist_id 
        FROM wishlist 
        WHERE product_id = $product_id 
        AND (user_id = $user_id OR ip_address = '$ip_address')
    ";

    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows == 0) {
        $insert_sql = "
            INSERT INTO wishlist (user_id, product_id, ip_address, created_at)
            VALUES (" . ($user_id ? $user_id : "NULL") . ", $product_id, '$ip_address', NOW())
        ";
        $conn->query($insert_sql);
    }
}

/* ===============================
   FETCH WISHLIST PRODUCTS
================================= */
$wishlist_sql = "
    SELECT 
        p.product_id,
        p.product_name,
        p.product_slug,
        p.product_img,
        p.product_price,

        sub.category_slug AS sub_category_slug,
        parent.category_slug AS parent_category_slug

    FROM wishlist w
    INNER JOIN product p ON p.product_id = w.product_id
    INNER JOIN category sub ON sub.category_id = p.category_id
    INNER JOIN category parent ON parent.category_id = sub.parent_id

    WHERE (w.user_id = $user_id OR w.ip_address = '$ip_address')
";

$wishlist_result = $conn->query($wishlist_sql);

$wishlist_result = $conn->query($wishlist_sql);
?>
<!doctype html>
<html>
<head>
    <?php include 'common/head.php'; ?>
</head>
<body>
<?php include 'common/header.php'; ?>

<div class="container mt-3">
    <h5>My Wishlist</h5>
    <div class="row">

        <?php while ($row = $wishlist_result->fetch_assoc()) { ?>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <img 
                        src="assets/imgs/<?= $row['parent_category_slug'] ?>/<?= $row['sub_category_slug'] ?>/<?= $row['product_slug'] ?>/<?= $row['product_img'] ?>" 
                        width="100%"
                    />

                    <div class="card-body">
                        <h5 class="card-title"><?= $row['product_name']; ?></h5>
                        <p>₹<?= $row['product_price']; ?></p>

                        <a href="cart.php?product_id=<?= $row['product_id']; ?>"
                           class="btn btn-primary btn-sm">
                           MOVE TO CART
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?php if ($wishlist_result->num_rows == 0) { ?>
            <p>Your wishlist is empty.</p>
        <?php } ?>

    </div>
</div>

<?php include 'common/footer.php'; ?>
</body>
</html>
