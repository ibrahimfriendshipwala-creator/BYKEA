php<?php
// index.php - Homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bykea Clone - Home</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #28a745; color: white; padding: 20px; text-align: center; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .services { display: flex; justify-content: space-around; flex-wrap: wrap; }
        .service-card { background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 20px; margin: 10px; width: 300px; text-align: center; transition: transform 0.3s; }
        .service-card:hover { transform: scale(1.05); }
        .service-card img { width: 100px; height: 100px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background-color: #218838; }
        footer { background-color: #333; color: white; text-align: center; padding: 10px; position: fixed; width: 100%; bottom: 0; }
        @media (max-width: 768px) { .services { flex-direction: column; } .service-card { width: 90%; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Bykea Clone</h1>
        <p>Your one-stop solution for ride-hailing and parcel delivery services.</p>
    </header>
    <div class="container">
        <section class="services">
            <div class="service-card">
                <img src="https://via.placeholder.com/100?text=Ride" alt="Ride">
                <h2>Ride Hailing</h2>
                <p>Book a ride instantly from anywhere to anywhere.</p>
                <button onclick="window.location.href='ride_book.php';">Book Ride</button>
            </div>
            <div class="service-card">
                <img src="https://via.placeholder.com/100?text=Parcel" alt="Parcel">
                <h2>Parcel Delivery</h2>
                <p>Send packages quickly and securely.</p>
                <button onclick="window.location.href='parcel_send.php';">Send Parcel</button>
            </div>
        </section>
        <section>
            <h2>Already a user?</h2>
            <button onclick="window.location.href='login.php';">Login</button>
            <button onclick="window.location.href='signup.php';">Signup</button>
        </section>
    </div>
    <footer>
        <p>&copy; 2025 Bykea Clone. All rights reserved.</p>
    </footer>
    <script>
        // Any additional JS if needed
    </script>
</body>
</html>
php<?php
// signup.php - User Signup
session_start();
$host = "localhost";
$db = "dbr5mx0gu9n03s";
$user = "up0ghncfmfakv";
$pass = "vznwqmh2glra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $type = $_POST['type']; // user or driver

    $sql = "INSERT INTO users (username, email, password, type) VALUES ('$username', '$email', '$password', '$type')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location.href = 'login.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background-color: #218838; }
        a { text-align: center; display: block; margin-top: 10px; color: #28a745; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Signup</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="type">
                <option value="user">User</option>
                <option value="driver">Driver</option>
            </select>
            <button type="submit">Signup</button>
        </form>
        <a href="login.php">Already have an account? Login</a>
    </div>
    <script>
        // JS if needed
    </script>
</body>
</html>
php<?php
// login.php - User Login
session_start();
$host = "localhost";
$db = "dbr5mx0gu9n03s";
$user = "up0ghncfmfakv";
$pass = "vznwqmh2glra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['type'] = $row['type'];
            if ($row['type'] == 'driver') {
                echo "<script>window.location.href = 'driver_dashboard.php';</script>";
            } else {
                echo "<script>window.location.href = 'profile.php';</script>";
            }
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found.";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background-color: #218838; }
        a { text-align: center; display: block; margin-top: 10px; color: #28a745; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="signup.php">Don't have an account? Signup</a>
    </div>
    <script>
        // JS if needed
    </script>
</body>
</html>
php<?php
// profile.php - Profile Management
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = "localhost";
$db = "dbr5mx0gu9n03s";
$user = "up0ghncfmfakv";
$pass = "vznwqmh2glra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id=$user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $sql = "UPDATE users SET username='$username', email='$email' WHERE id=$user_id";
    $conn->query($sql);
    echo "<script>window.location.href = 'profile.php';</script>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .profile-container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
        .links { margin-top: 20px; }
        .links button { margin: 10px 0; }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Profile Management</h2>
        <form method="POST">
            <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            <button type="submit">Update Profile</button>
        </form>
        <div class="links">
            <button onclick="window.location.href='ride_book.php';">Book Ride</button>
            <button onclick="window.location.href='parcel_send.php';">Send Parcel</button>
            <button onclick="window.location.href='track.php';">Track</button>
            <button onclick="window.location.href='logout.php';">Logout</button>
        </div>
    </div>
    <script>
        // JS if needed
    </script>
</body>
</html>
php<?php
// ride_book.php - Ride Booking
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = "localhost";
$db = "dbr5mx0gu9n03s";
$user = "up0ghncfmfakv";
$pass = "vznwqmh2glra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $pickup = $_POST['pickup'];
    $dropoff = $_POST['dropoff'];
    $distance = rand(1, 20); // Simulate distance
    $price = $distance * 10; // Simulate price
    $status = 'pending';

    $sql = "INSERT INTO rides (user_id, pickup, dropoff, distance, price, status) VALUES ($user_id, '$pickup', '$dropoff', $distance, $price, '$status')";
    if ($conn->query($sql) === TRUE) {
        $ride_id = $conn->insert_id;
        // Simulate notification
        mail($user['email'], "Ride Booked", "Your ride is booked. ID: $ride_id");
        echo "<script>window.location.href = 'track.php?ride_id=$ride_id';</script>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ride</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Book a Ride</h2>
        <form method="POST">
            <input type="text" name="pickup" placeholder="Pickup Location" required>
            <input type="text" name="dropoff" placeholder="Drop-off Location" required>
            <button type="submit">Book Ride</button>
        </form>
    </div>
    <script>
        // Simulate price calculation (in real, use Maps API)
        console.log('Price based on distance');
    </script>
</body>
</html>
php<?php
// parcel_send.php - Parcel Delivery
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = "localhost";
$db = "dbr5mx0gu9n03s";
$user = "up0ghncfmfakv";
$pass = "vznwqmh2glra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $pickup = $_POST['pickup'];
    $dropoff = $_POST['dropoff'];
    $details = $_POST['details'];
    $status = 'pending';

    $sql = "INSERT INTO parcels (user_id, pickup, dropoff, details, status) VALUES ($user_id, '$pickup', '$dropoff', '$details', '$status')";
    if ($conn->query($sql) === TRUE) {
        $parcel_id = $conn->insert_id;
        // Simulate notification
        mail($user['email'], "Parcel Sent", "Your parcel is sent. ID: $parcel_id");
        echo "<script>window.location.href = 'track.php?parcel_id=$parcel_id';</script>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Parcel</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Send Parcel</h2>
        <form method="POST">
            <input type="text" name="pickup" placeholder="Pickup Location" required>
            <input type="text" name="dropoff" placeholder="Drop-off Location" required>
            <textarea name="details" placeholder="Parcel Details" required></textarea>
            <button type="submit">Send Parcel</button>
        </form>
    </div>
    <script>
        // JS if needed
    </script>
</body>
</html>
php<?php
// track.php - Real-time Tracking
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

// This page will use JS to poll for status
$ride_id = isset($_GET['ride_id']) ? $_GET['ride_id'] : null;
$parcel_id = isset($_GET['parcel_id']) ? $_GET['parcel_id'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .track-container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        #status { font-size: 18px; color: #28a745; }
    </style>
</head>
<body>
    <div class="track-container">
        <h2>Tracking</h2>
        <p id="status">Loading status...</p>
    </div>
    <script>
        function updateStatus() {
            // Simulate AJAX call to get_status.php
            // In real, use fetch to get JSON status
            fetch('get_status.php?ride_id=<?php echo $ride_id; ?>&parcel_id=<?php echo $parcel_id; ?>')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('status').innerText = data.status;
                })
                .catch(error => console.error('Error:', error));
        }
        setInterval(updateStatus, 5000); // Poll every 5 seconds
        updateStatus();
    </script>
</body>
</html>
php<?php
// get_status.php - API for status (called by JS)
header('Content-Type: application/json');
session_start();
$host = "localhost";
$db = "dbr5mx0gu9n03s";
$user = "up0ghncfmfakv";
$pass = "vznwqmh2glra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(['status' => 'Error']));
}

$ride_id = isset($_GET['ride_id']) ? $_GET['ride_id'] : null;
$parcel_id = isset($_GET['parcel_id']) ? $_GET['parcel_id'] : null;

if ($ride_id) {
    $sql = "SELECT status FROM rides WHERE id=$ride_id";
} elseif ($parcel_id) {
    $sql = "SELECT status FROM parcels WHERE id=$parcel_id";
}
$result = $conn->query($sql);
$row = $result->fetch_assoc();
echo json_encode(['status' => $row['status'] ?? 'Unknown']);

$conn->close();
?>
php<?php
// driver_dashboard.php - Driver Dashboard
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'driver') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = "localhost";
$db = "dbr5mx0gu9n03s";
$user = "up0ghncfmfakv";
$pass = "vznwqmh2glra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];
    $type = $_POST['type'];
    $driver_id = $_SESSION['user_id'];
    if ($type == 'ride') {
        $sql = "UPDATE rides SET driver_id=$driver_id, status='accepted' WHERE id=$request_id";
    } else {
        $sql = "UPDATE parcels SET driver_id=$driver_id, status='accepted' WHERE id=$request_id";
    }
    $conn->query($sql);
}

// Fetch pending requests
$rides_sql = "SELECT * FROM rides WHERE status='pending'";
$parcels_sql = "SELECT * FROM parcels WHERE status='pending'";
$rides = $conn->query($rides_sql);
$parcels = $conn->query($parcels_sql);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .dashboard { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .request { border-bottom: 1px solid #ccc; padding: 10px; }
        button { background-color: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>Driver Dashboard</h2>
        <h3>Pending Rides</h3>
        <?php while($row = $rides->fetch_assoc()): ?>
            <div class="request">
                <p>Ride from <?php echo $row['pickup']; ?> to <?php echo $row['dropoff']; ?></p>
                <form method="POST">
                    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="type" value="ride">
                    <button type="submit">Accept</button>
                </form>
            </div>
        <?php endwhile; ?>
        <h3>Pending Parcels</h3>
        <?php while($row = $parcels->fetch_assoc()): ?>
            <div class="request">
                <p>Parcel from <?php echo $row['pickup']; ?> to <?php echo $row['dropoff']; ?></p>
                <form method="POST">
                    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="type" value="parcel">
                    <button type="submit">Accept</button>
                </form>
            </div>
        <?php endwhile; ?>
        <button onclick="window.location.href='logout.php';">Logout</button>
    </div>
    <script>
        // JS if needed
    </script>
</body>
</html>
php<?php
// logout.php - Logout
session_start();
session_destroy();
?>
<script>
    window.location.href = 'index.php';
</script>
