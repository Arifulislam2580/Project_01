<?php
// Start the session
session_start();
include 'config.php';
// Check if the total amount and given amount are set in session
if(isset($_SESSION['totalAmount']) && isset($_POST['amount'])) {
    // Retrieve total amount from session
    $total_amount = $_SESSION['totalAmount'];

    // Retrieve given amount from POST data
    $given_amount = $_POST['amount'];

    // Destroy the session variable to clear the total amount
    unset($_SESSION['totalAmount']);

    // Check if the given amount is less than or equal to the total amount
    if($given_amount < $total_amount) {
        // If less, show insufficient message
        $message = "Insufficient payment amount!";
    } else {
        $userID=$_SESSION['userid'];
        $sql = "SELECT * FROM userinformation WHERE UserID = $userID";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // User information found, fetch and store it
    $row = $result->fetch_assoc();
    $userName = $row['Name'];
    $userAddress = $row['Address'];
    $userMobile = $row['ContactNumber'];
    $userEmail = $row['Email'];

        // If more or equal, calculate the change
        $change = $given_amount - $total_amount;
        // Prepare success message with change
        $message = "Payment successful! Your change is: $" .$change;

        $delivery_info = "
            <h2>Delivery Information</h2>
            <p><strong>Name:</strong> $userName</p>
            <p><strong>Address:</strong> $userAddress</p>
            <p><strong>Mobile:</strong>  $userMobile</p>
            <p><strong>Email:</strong>  $userEmail</p>
           
        ";
    }
}
} else {
    // If total amount or given amount is not set, redirect to the payment page
    header("Location: payment.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Process</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            margin-bottom: 10px;
        }
        .delivery-info {
            background-color: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
            margin-top: 20px;
        }

        button {
            background-color: #4CAF50;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            padding: 12px 20px;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
        }

        .home-button {
            background-color: #007bff;
            margin-top: 20px;
        }

        .home-button:hover {
            background-color: #0056b3;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Payment Process</h1>
        <p><?php echo $message; ?></p>
        <?php
        if(isset($delivery_info)) {
            echo '<div class="delivery-info">' . $delivery_info . '</div>';
        }
        ?>
    <a href="dashboard.php" class="button home-button">Back to Home</a>

    </div>
    
    </div>
    
    

</body>
</html>
