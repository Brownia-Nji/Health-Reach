<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Hospital Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            background-color: rgb(15, 14, 61);
            padding: 30px;
            color: white;
            height: 100vh;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 15px;
        }
        .main-content {
            flex-grow: 1;
            padding: 30px;
        }
        .card-header{
            color: white;
            background-color: rgb(15, 14, 61);
        }
        .card-header p{
            float: right;
            background:  rgb(12, 203, 203);
            padding: 3px 7px;
            border-radius: 20px;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
        }
        .card-header p a{
            color: white;
            text-align: center;
            padding: 10px;
        }
        .card {
            margin-bottom: 20px;
        }
        input{
            outline: none;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Staff Dashboard</h2>
        <a href="#add-doctor">Add Doctor</a> 
        <a href="#delete-doctor">Delete Doctor</a>
        <a href="#add-specialty">Add Specialty</a>
        <a href="#delete-specialty">Delete Specialty</a>
    </div>

    <div class="main-content">
        <div id="add-doctor" class="card">
            <div class="card-header"> Add Doctor <p> <a href="login.php">Logout</a></p></div>
            <div class="card-body">
                <form action="add_doctor.php" method="POST">
                    <div class="form-group">
                        <label for="doctor-name">Doctor Name</label>
                        <input type="text" class="form-control" id="doctor-name" name="doctor_name" required>
                    </div>
                    <div class="form-group">
                        <label for="specialty-id">Specialty</label>
                        <input type="text" class="form-control" id="specialty-id" name="specialty_id"required>
                      
                    </div>
                    <button type="submit" class="btn btn-primary">Add Doctor</button>
                </form>
            </div>
        </div>

        <div id="delete-doctor" class="card">
            <div class="card-header">
                Delete Doctor
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Specialty</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Fetch and display doctor records from the database -->
                        <?php
                        // Database connection
                                    

                        $conn = new mysqli("localhost", "root", "", "registrationsystem");

                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        $sql = "SELECT doctors.id, doctors.name AS doctor_name, specialties.name AS specialty_name 
                                FROM doctors 
                                JOIN specialties ON doctors.specialty_id = specialties.id";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>" . $row['id'] . "</td>
                                        <td>" . $row['doctor_name'] . "</td>
                                        <td>" . $row['specialty_name'] . "</td>
                                        <td><a href='delete_doc.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\");'>Delete</a></td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No doctors found.</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="add-specialty" class="card">
            <div class="card-header">
                Add Specialty
            </div>
            <div class="card-body">
                <form action="add_specialty.php" method="POST">
                    <div class="form-group">
                        <label for="specialty-name">Specialty Name</label>
                        <input type="text" class="form-control" id="specialty-name" name="specialty_name" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Specialty</button>
                </form>
            </div>
        </div>

        <div id="delete-specialty" class="card">
            <div class="card-header">
                Delete Specialty
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Fetch and display specialty records from the database -->
                        <?php
                        // Database connection
                        $conn = new mysqli("localhost", "root", "", "registrationsystem");

                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        $sql = "SELECT * FROM specialties";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>" . $row['id'] . "</td>
                                        <td>" . $row['name'] . "</td>
                                        <td><a href='delete_speciality.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\");'>Delete</a></td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>No specialties found.</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
