<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management Admin Panel</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php
    // Database connection parameters
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "registrationsystem"; // Replace with your actual database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Queries to count total users, total staff, and total hospitals
    $totalUsersQuery = "SELECT COUNT(*) AS total_users FROM people"; // Replace 'people' with your actual users table name
    $totalStaffQuery = "SELECT COUNT(*) AS total_staff FROM staffs"; // Replace 'staffs' with your actual staff table name
    $totalHospitalsQuery = "SELECT COUNT(*) AS total_hospitals FROM hospitals"; // Replace 'hospitals' with your actual hospitals table name

    // Execute queries and handle errors
    $totalUsersResult = $conn->query($totalUsersQuery);
    $totalStaffResult = $conn->query($totalStaffQuery);
    $totalHospitalsResult = $conn->query($totalHospitalsQuery);

    if (!$totalUsersResult || !$totalStaffResult || !$totalHospitalsResult) {
        echo "Error: " . $conn->error;
        $totalUsers = $totalStaff = $totalHospitals = 0; // Set default values in case of error
    } else {
        $totalUsers = $totalUsersResult->fetch_assoc()['total_users'];
        $totalStaff = $totalStaffResult->fetch_assoc()['total_staff'];
        $totalHospitals = $totalHospitalsResult->fetch_assoc()['total_hospitals'];
    }

    // Query to get users for the manage users section
    $usersQuery = "SELECT id, username, email FROM people"; // Replace 'people' with your actual users table name
    $usersResult = $conn->query($usersQuery);

    if ($usersResult === false) {
        echo "Error: " . $conn->error; // Display error if query fails
        $usersResult = null; // Ensure $usersResult is not used if query failed
    }

    // Handle form submission for adding hospitals
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_hospital'])) {
        $name = $_POST['hospital_name'];
        $rating = $_POST['hospital_rating'];
        // $link = $_POST['hospital_link'];
        $image = $_FILES['hospital_image']['tmp_name'];

        // Handle file upload
        $imageContent = file_get_contents($image);
        $imageContent = $conn->real_escape_string($imageContent);

        $insertQuery = "INSERT INTO hospitals (image, name,ratings) VALUES ('$imageContent','$name', '$rating')";

        if ($conn->query($insertQuery) === TRUE) {
            echo "<script>alert('New hospital added successfully!');</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }

    // Handle form submission for deleting a hospital
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_hospital'])) {
        $hospitalIdToDelete = $_POST['hospital_id'];

        $deleteQuery = "DELETE FROM hospitals WHERE id = $hospitalIdToDelete";
        if ($conn->query($deleteQuery) === TRUE) {
            echo "<script>alert('Hospital deleted successfully!');</script>";
        } else {
            echo "Error deleting hospital: " . $conn->error;
        }
    }

    // Query to get hospitals for the manage hospitals section
    $hospitalsQuery = "SELECT id, name, images, ratings FROM hospitals"; // Replace 'hospitals' with your actual hospitals table name
    $hospitalsResult = $conn->query($hospitalsQuery);

    if ($hospitalsResult === false) {
        echo "Error: " . $conn->error; // Display error if query fails
        $hospitalsResult = null; // Ensure $hospitalsResult is not used if query failed
    }
    ?>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="#dashboard">Dashboard</a></li>
            <li><a href="#users">Users</a></li>
            <li><a href="#add">Add</a></li>
            <li><a href="#settings">Settings</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <h1>Admin Dashboard</h1>
            <button id="logout"><a href="../main.php" style="color:white;">Logout</a></button>
        </header>

        <section id="dashboard" class="dashboard">
            <h2>System Overview</h2>
            <div class="stats">
                <div class="stat">
                    <h3>Total Users</h3>
                    <p id="total-users"><?php echo $totalUsers; ?></p>
                </div>
                <div class="stat">
                    <h3>Total Staffs</h3>
                    <p id="active-sessions"><?php echo $totalStaff; ?></p>
                </div>
                <div class="stat">
                    <h3>Total Hospitals</h3>
                    <p id="reviews-count"><?php echo $totalHospitals; ?></p>
                </div>
            </div>
        </section>

        <section id="users" class="users">
            <h2>Manage Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="user-list">
                    <?php
                    if ($usersResult && $usersResult->num_rows > 0) {
                        while ($user = $usersResult->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                            echo "<td>Active</td>";
                            echo "<td>
                                <button onclick=\"blockUser(" . htmlspecialchars($user['id']) . ")\">Block</button>
                                <button onclick=\"suspendUser(" . htmlspecialchars($user['id']) . ")\">Suspend</button>
                                <button onclick=\"deleteUser(" . htmlspecialchars($user['id']) . ")\">Delete</button>
                            </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section id="add" class="add">
            <h2>Add and Manage Hospitals</h2>
            <!-- Add Hospital Form -->
            <form action="" method="post" enctype="multipart/form-data">
                <label for="hospital_name">Hospital Name:</label>
                <input type="text" id="hospital_name" name="hospital_name" required>
                
                <label for="hospital_rating">Rating:</label>
                <input type="number" id="hospital_rating" name="hospital_rating" min="1" max="5" required>
                
                <!-- <label for="hospital_link">Link:</label>
                <input type="url" id="hospital_link" name="hospital_link" required> -->
                
                <label for="hospital_image">Image:</label>
                <input type="file" id="hospital_image" name="hospital_image" accept="image/*" required>
                
                <button type="submit" name="add_hospital">Add Hospital</button>
            </form>

            <!-- Hospitals Table -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Rating</th>
                        <th>Link</th>
        
                    </tr>
                </thead>
                <tbody id="hospital-list">
                <?php
                    if ($hospitalsResult && $hospitalsResult->num_rows > 0) {
                        while ($hospital = $hospitalsResult->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($hospital['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($hospital['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($hospital['ratings']) . "</td>";
                            echo "<td>
                                <form action=\"\" method=\"post\" style=\"display:inline;\">
                                    <input type=\"hidden\" name=\"hospital_id\" value=\"" . htmlspecialchars($hospital['id']) . "\">
                                    <button type=\"submit\" name=\"delete_hospital\">Delete</button>
                                </form>
                            </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No hospitals found</td></tr>";
                    }
                ?>
                </tbody>
            </table>
        </section>

        <section id="settings" class="settings">
            <h2>Settings</h2>
            <form id="settings-form">
                <label for="site-name">Site Name:</label>
                <input type="text" id="site-name" name="site-name">

                <label for="site-email">Site Email:</label>
                <input type="email" id="site-email" name="site-email">

                <button type="submit">Save Changes</button>
            </form>
        </section>
        </section>
    </div>

    <script src="admin.js"></script>
</body>
</html>
