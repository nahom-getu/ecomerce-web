<?php
// Start the session
// Ensure this is at the very beginning of the file before any HTML output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Authentication Check ---
// Check if the user is logged in. If not, redirect to the login page.
if (!isset($_SESSION['user_id'])) {
    // In a real application, you might want to store the current page in a session variable
    // before redirecting, so the user can be sent back after login.
    // $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.html'); // Redirect to your login page
    exit(); // Stop script execution
}

// --- Placeholder Logic: Fetching User Data ---
$user_id = $_SESSION['user_id'];

// In a real application, you would fetch user data from your database based on $user_id
// Replace this placeholder function with your actual database query logic.
function getUserData($userId) {
    // Example dummy data. Replace this with your database query (e.g., SELECT * FROM users WHERE id = ?)
    // Use prepared statements for security!
    if ($userId == 123) { // Assume user_id 123 is logged in for this example
        return [
            'id' => 123,
            'name' => 'John Doe', // Fetch from DB
            'email' => 'john.doe@example.com', // Fetch from DB
            'phone' => '0911223344', // Fetch from DB
            'address' => 'Addis Ababa, Bole, 05, House 123', // Fetch from DB
            'registration_date' => '2023-01-15' // Fetch from DB
        ];
    } else {
        // User ID not found in dummy data (or database in a real app)
        return null;
    }
}

$user = getUserData($user_id);

// Handle case where user data fetching might fail (less likely after successful auth, but good practice)
if (!$user) {
    // Log this error (e.g., error_log("User ID {$user_id} not found after login."))
    // Display an error message or redirect back to login/error page
    $error_message = "Could not load profile data.";
    // For a critical error like this, you might want to force re-login:
    // unset($_SESSION['user_id']);
    // header('Location: login.html');
    // exit();
}


// --- Placeholder Logic: Fetching User Orders ---
// In a real application, you would fetch orders associated with this $user_id from your database.
// Replace this placeholder data with your actual database query results.
$orders = [
    // Example Order 1 (replace with database results)
    [
        'id' => 'ORD12345', // Fetch from DB
        'date' => '2024-07-20 10:30:00', // Fetch from DB (use appropriate format for date functions)
        'total' => 7089.00, // Fetch from DB
        'status' => 'Delivered', // Fetch from DB
        'items' => [ // Fetch related order items from DB
             ['name' => 'Classic Men Sneaker', 'quantity' => 1, 'price' => 3999.00],
             ['name' => 'Elegant Women Sandal', 'quantity' => 1, 'price' => 2990.00],
        ]
    ],
    // Example Order 2 (replace with database results)
    [
        'id' => 'ORD12346', // Fetch from DB
        'date' => '2024-07-25 14:00:00', // Fetch from DB
        'total' => 4500.00, // Fetch from DB
        'status' => 'Processing', // Fetch from DB
         'items' => [ // Fetch related order items from DB
             ['name' => 'Kids Running Shoe', 'quantity' => 1, 'price' => 4400.00], // Example price might be wrong here, fixed total is 4500
        ]
    ],
    // Add more orders dynamically from your database...
];

// --- End of Placeholder Logic ---

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Set Up Shoes</title>
    <style>
        /* Your existing CSS styles go here */
        :root {
          --primary: #4a90e2;
          --primary-dark: #3a7bc8;
          --secondary: #f8f9fa;
          --dark: #343a40;
          --light: #f8f9fa;
          --border: #dee2e6;
          --border-light: #e9ecef;
          --success: #28a745;
          --danger: #dc3545;
          --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
          --radius: 8px;
        }

        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html {
          font-size: 16px;
          scroll-behavior: smooth;
        }

        body {
          background-color: #f5f7fa;
          color: #333;
          line-height: 1.6;
          min-height: 100vh;
          display: flex;
          flex-direction: column;
        }

        a {
          text-decoration: none;
          color: inherit;
        }

        button {
          cursor: pointer;
          border: none;
          outline: none;
        }

        .btn {
          display: inline-block;
          padding: 10px 20px;
          background: var(--primary);
          color: white;
          border-radius: var(--radius);
          font-weight: 600;
          transition: all 0.3s ease;
          text-align: center;
        }

        .btn:hover {
          background: var(--primary-dark);
          transform: translateY(-2px);
          box-shadow: var(--shadow);
        }

        .btn-primary {
          background: var(--primary);
          color: white;
        }

        .container {
          width: 100%;
          max-width: 1200px;
          margin: 100px auto 40px;
          padding: 0 20px;
          flex-grow: 1; /* Allows the container to grow and push footer down */
        }

        /* HEADER STYLES */
        .header {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          background: white;
          box-shadow: var(--shadow);
          padding: 15px 5%;
          display: flex;
          justify-content: space-between;
          align-items: center;
          z-index: 1000;
        }

        .logo {
          font-size: 1.8rem;
          font-weight: 700;
        }

        .logo span {
          color: var(--primary);
        }

        .navbar {
          display: flex;
          gap: 25px;
        }

        .navbar a {
          font-weight: 500;
          transition: color 0.3s;
        }

        .navbar a:hover {
          color: var(--primary);
        }

        .header-icons {
          display: flex;
          gap: 15px;
        }

        .header-icons a {
          font-size: 1.2rem;
          transition: color 0.3s;
        }

        .header-icons a:hover {
          color: var(--primary);
        }

        .header-icons .active {
          color: var(--primary);
        }

        /* FOOTER STYLES */
        .footer {
          background: var(--dark);
          color: white;
          text-align: center;
          padding: 20px;
          margin-top: auto; /* Pushes the footer to the bottom */
        }

        /* --- CUSTOMER PAGE SPECIFIC STYLES --- */
        h1 {
           margin-bottom: 30px;
           font-size: 2rem;
           color: var(--dark);
        }

        h2 { /* For section titles */
            margin-top: 40px;
            margin-bottom: 20px;
            font-size: 1.6rem;
            color: var(--dark);
            border-bottom: 1px solid var(--border-light);
            padding-bottom: 10px;
        }

        .customer-content {
            background: white;
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .profile-details p {
            margin-bottom: 15px;
            font-size: 1.1rem;
            color: #555;
        }

        .profile-details strong {
            display: inline-block;
            width: 120px; /* Align labels */
            color: var(--dark);
        }

        .profile-form .form-group {
            margin-bottom: 20px;
        }

        .profile-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #495057;
        }

        .profile-form input[type="text"],
        .profile-form input[type="email"],
        .profile-form input[type="tel"] {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: border-color 0.3s;
        }

         .profile-form input[type="text"]:focus,
         .profile-form input[type="email"]:focus,
         .profile-form input[type="tel"]:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.25);
        }

        .orders-list {
            margin-top: 30px;
        }

        .order-item {
            background: var(--secondary);
            border-radius: var(--radius);
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--border-light);
        }

        .order-item h4 {
            margin-bottom: 10px;
            color: var(--primary-dark);
            font-size: 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-item p {
            margin-bottom: 5px;
            color: #555;
        }

        .order-item .status {
            font-weight: 600;
            /* Use classes for dynamic status colors */
        }
         .order-item .status.Delivered {
            color: var(--success);
         }
         .order-item .status.Processing {
            color: orange;
         }
          .order-item .status.Cancelled {
            color: var(--danger);
         }


        .order-item .items-list {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
            font-size: 0.95rem;
        }
         .order-item .items-list p {
             margin-bottom: 3px;
             display: flex;
             justify-content: space-between;
         }


        /* Responsive adjustments */
        @media (max-width: 900px) { /* Added responsiveness for cart/payment grid styles potentially impacting other pages */
             .header {
                flex-wrap: wrap;
                padding: 15px;
              }

              .navbar {
                order: 3;
                width: 100%;
                margin-top: 15px;
                justify-content: center;
                flex-wrap: wrap;
              }
        }
        @media (max-width: 600px) {
            .container {
                margin-top: 120px; /* Adjust for header */
                padding: 0 15px;
            }
            .profile-details strong {
                 width: 100px; /* Adjust alignment width */
            }
             .order-item h4 {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
             }
              .order-item h4 span:last-child {
                 font-size: 0.9em;
                 font-weight: normal;
              }
               .navbar {
                 gap: 10px;
                 font-size: 0.9rem;
               }
        }


    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- This is the PHP version. It requires a web server with PHP to run. -->
    <!-- It includes authentication checks and dynamic data display. -->

    <header class="header">
        <!-- You could use a PHP include here for a reusable header -->
        <?php
        // include 'header.php'; // Example include path
        ?>
        <a href="home.html" class="logo">Set<span>Up</span></a>
        <nav class="navbar">
            <a href="home.html">Home</a>
            <a href="men.html">Men</a>
            <a href="women.html">Women</a>
            <a href="kids.html">Kids</a>
        </nav>
        <div class="header-icons">
            <a href="cart.html"><i class="fas fa-shopping-cart"></i></a>
            <a href="customer.php" class="active"><i class="fas fa-user"></i></a> <!-- Link to this PHP page, set active -->
        </div>
         <!-- End of potential PHP include -->
    </header>

    <main class="container">
        <h1>My Account</h1>

        <?php if (isset($error_message)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: var(--radius); margin-bottom: 20px;">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($user): // Check if user data was successfully loaded ?>
            <div class="customer-content">

                <h2>Profile Information</h2>
                <!-- Display Dynamic User Details from PHP $user variable -->
                <div class="profile-details">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                    <!-- Format date using PHP's date() function -->
                    <p><strong>Member Since:</strong> <?php echo htmlspecialchars(date('F j, Y', strtotime($user['registration_date']))); ?></p>
                </div>

                <!-- Optional: Profile Edit Form (requires backend processing) -->
                <!-- Uncomment and adjust action/method as needed if implementing profile editing -->
                <!--
                <h3 style="margin-top: 30px; margin-bottom: 15px;">Edit Profile</h3>
                <form action="update_profile.php" method="POST" class="profile-form">
                     <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['id']); ?>"> // Include user ID
                    <div class="form-group">
                        <label for="edit_name">Full Name</label>
                        <input type="text" id="edit_name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                     <div class="form-group">
                        <label for="edit_phone">Phone Number</label>
                        <input type="tel" id="edit_phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>
                     <div class="form-group">
                        <label for="edit_address">Address</label>
                        <input type="text" id="edit_address" name="address" value="<?php echo htmlspecialchars($user['address']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
                -->

                <h2>Order History</h2>
                <div class="orders-list">
                    <!-- Loop through orders using PHP -->
                    <?php if (empty($orders)): ?>
                        <p>You have no orders yet.</p>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <div class="order-item">
                                <h4>
                                    Order #<?php echo htmlspecialchars($order['id']); ?>
                                    <!-- Format date using PHP -->
                                    <span><?php echo htmlspecialchars(date('F j, Y', strtotime($order['date']))); ?></span>
                                </h4>
                                <!-- Format total using PHP -->
                                <p>Total: <strong>Birr <?php echo number_format($order['total'], 2); ?></strong></p>
                                <!-- Display status dynamically, apply class for color -->
                                <p>Status: <span class="status <?php echo htmlspecialchars($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></p>

                                <!-- Optional: Loop through order items using PHP -->
                                <div class="items-list">
                                    <p style="font-weight: 600; margin-bottom: 5px;">Items:</p>
                                     <?php if (!empty($order['items'])): ?>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <p>
                                                <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo htmlspecialchars($item['quantity']); ?>)</span>
                                                <span>Birr <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                            </p>
                                        <?php endforeach; ?>
                                     <?php else: ?>
                                         <p>No items listed for this order.</p>
                                     <?php endif; ?>
                                </div>

                                <!-- Optional: Link to detailed order view -->
                                <!-- Uncomment and replace # with actual link passing order ID -->
                                <!-- <p style="margin-top: 10px;"><a href="order_details.php?id=<?php echo htmlspecialchars($order['id']); ?>" style="color: var(--primary);">View Details</a></p> -->
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <!-- End PHP loop for orders -->
                </div>

            </div>
        <?php endif; // End if user exists check ?>

    </main>

    <footer class="footer">
        <!-- You could use a PHP include here for a reusable footer -->
        <?php
        // include 'footer.php'; // Example include path
        ?>
        <p>Copyright © 2025 Set up clothes and shoes. All rights reserved.</p>
         <!-- End of potential PHP include -->
    </footer>

    <!-- No specific JavaScript needed for this display page unless adding features like editing -->
    <script>
      // Add any general or page-specific scripts here if needed
    </script>
</body>
</html>