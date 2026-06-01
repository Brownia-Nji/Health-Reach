<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- link to awesom icons  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="main.css">
    <title>Home - Health Reach</title>
</head>

<body>
    <section class=" main-overview ">

        <!-- start of top bar -->
    <div class="sticky"> 
        <div class="top-navigation-bar">
            
            <h1> HEALTH <span style="color:  rgb(12, 203, 203) ;"> REACH  </span> </h1> 
            <h3 id="red-color "> EMERGENCY <br> <p class="sub-main-header "> (+237) 652-471-955 </p> </h3>
            <h3> LOCATION <br> <p class="sub-main-header "> Health Recach Center Buea </p> </h3>
        </div>
        <!-- end of top bar! -->

        <!-- start of nsvigation bar for meduim screen -->
        <div class="meduim-screen-top-navigation-bar "> 
            <div class="header">
                <h1> HEALTH <span style="color:  rgb(12, 203, 203) ;"> REACH  </span> </h1> 
                <button class="nav-bar-open-medium-screen" onclick="openNavBar()" > &#9776; </button>
            </div>
        </div>
        <!-- end of medium screen  -->

        <!-- start of navigation bar  -->
        <div class="navigation-bar" >
            <div class="navigation-links"  id="navBar" style="margin-top:-13px;">
                <ul>
                    <button class="nav-bar-close-medium-screen" onclick="closeNavBar()" > Close &times; </button>
                    <li> <a class="active" href="#"> Home </a>  </li>
                    <li> <a href="about/about.html"> About  </a>  </li>
                    <li> <a target="_blank" href="hospitals/hospitals.php"> Hospitals </a>  </li>
                    <li> <a target="_blank" href="contact/contacts.html"> Contact  </a>  </li>
                    <li style="float: right " class= "singin" > <a href="authentication/dicision.html">Sign In</a>  </li> 

                </ul>
            </div>
        </div>
    </div>
    <!-- End of navigation bar -->

        <!-- Section text -->
        <div class="main-text">
            <h3> CARING FOR LIFE AND</h3>
            <h1> Leading The Way <br> To Medical Excellence! </h1>
            <h4> <a target="_blank" href=" "> Visit Us To Know More </a> </h4> <!--takes you to the about page-->
        </div>
    </section>

    <section class="about-us">
        <div class="about">
            <div class="about-item">
                <a href="img/logo.jpg">
                    <img src="img/logo.jpg" height="550px " width="400px " alt="about-us image">
                </a>
            </div>
            <div class="about-item">
                <h3> ABOUT US </h3>
                <h1>Best Medical Care For Yourself And Your Family</h1>
                <p>
                    At Health Reach, we believe healthcare is a fundamental right, and everyone deserves access to the best 
                    medical care. Our journey began with a mission to bridge the gap between patients and healthcare, ensuring
                    each individual finds the right hospital for their unique needs. We are dedicated to transforming how
                    patients connect with hospitals through our advanced hospital management system, which recommends the 
                    best hospitals based on specific requirements, medical history, and preferences. Navigating the healthcare
                    system can be overwhelming, especially during illness or emergencies. Driven by empathy, our team is 
                    committed to making this journey smoother for you, supporting you every step of the way.
                    
                </p>
                <div class="rounded-tag">
                    <div class="tages">
                            <!-- include a nice icon representing doctors  -->
                            <h4 >Qualified <br> <small > Doctors</small> </h4>
                    </div>
                    <div class="tages">
                            <!-- include a nice icon representing emergency   -->
                            <h4 >Emergency <br> <small > Services </small> </h4>
                    </div>
                    <div class="tages">
                            <!-- include a nice icon representing recommendaions   -->
                            <h4 >Best <br> <small > Recommendations</small> </h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- Start section for hospitals patnership -->
    <section class="patnership-hospitals ">
        <h3> Patnership Hospitals </h3>
        <h1> We Are Patnership With Over 5+ Diffrent <br> Hospitals In Buea  </h1>

            <!-- php for db connection. -->
            <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $database = "hospital_system";

                // Create db connection
                $conn = new mysqli($servername, $username, $password, $database);

                // Check db connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Fetch hospital data
                $sql = "SELECT * FROM hospital";
                $result = $conn->query($sql);
            ?>

            <!-- displayin' the hospitals from the database. -->
                <div class="container">
                    <div class="row">
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<div class="hospital">';
                                echo '<div class="hospital-image">';
                                echo '<img src="img/hospital images/' . $row['image'] . '" alt="' . $row['name'] . '">';
                                echo '</div>';
                                echo '<div class="hospital-info">';
                                echo '<h2>' . $row['name'] . '</h2>';
                                echo '<p>' . $row['address'] . '</p>';
                                echo '<p>Ratings: ' . $row['ratings'] . '</p>';
                                echo '<p>Website: <a href="' . $row['website'] . '" target="_blank">' . $row['website'] . '</a></p>';
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo 'No hospitals found.';
                        }
                        $conn->close();
                        ?>
                    </div>
                </div>

    </section>

    <!-- Start of contact session -->
    <section class="contact-main">
        <h3> Contact HRI </h3>
        <h1> Get In Touch With Us Directly </h1>
        <div class="form">
            <div class="form-row">
                <div class="form-col">
                    <div>
                        <i class="fa fa-hospital-o" aria-hidden="true"></i>
                        <span>
                            <h4> Health Reach International </h4>
                                <p> Buea,  South-West,  CMR </p>
                        </span>
                    </div>
                    <div>
                        <i class="fa fa-phone-square" aria-hidden="true"></i>
                        <span>
                            <h4> + (237) 012-345-678 </h4>
                                <p> Open Always, For Helath Services  </p>
                        </span>
                    </div>
                <div>
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <span>
                        <h4> hri@gmail.com </h4>
                                <p> Email Us Directly </p>
                    </span>
                </div>
            </div>
                <div class="form-col">
                    <!-- connect directly to an email addrees using php -->
                    <form action="https://api.web3forms.com/submit" method="post" >
                        <input type="hidden" name="access_key" value="b7141668-e278-4d75-bc8f-e1fd6b89ee5d">
                        <input type="text" name="name" placeholder="user name" autocomplete="off" required>
                        <input type="email" name="email" placeholder="user email" autocomplete="off"  required>
                        <input type="text" name="location" placeholder="current location" autocomplete="off" required>  
                        <textarea name="message" placeholder="Hi Team HRI"  cols="20" rows="4" autocomplete="off" required></textarea>
                        <button type="submit" name = "submit"> Send Message </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Sign in for smaller screen -->
    <section class="sign-in-small-sreen">
        <h3> Sign In </h3>
        <h1> Create an Account to acess all our Features </h1>
        <div class="form-col">

        <!-- php for sign up handling into same data base -->
        <?php
          require('authentication/db.php');

            if (isset($_REQUEST['username'])) {
                $username = htmlspecialchars($_REQUEST['username']); // removes backslashes
                $username = mysqli_real_escape_string($con, $username);  //escapes special characters in a string
                $email    = stripslashes($_REQUEST['email']);
                $email    = mysqli_real_escape_string($con, $email);
                $passwordx = stripslashes($_REQUEST['passwordx']);
                $passwordx= mysqli_real_escape_string($con, $passwordx);
                $gender = $_REQUEST['gender'];
                $gender = mysqli_real_escape_string($con, $gender);
                $passwordLenght = strlen($passwordx);
                
        
                if($passwordLenght < 8){
                    echo "<div class='forms_erro'>
                            <h3>Password lenght must be atleast 8 characters minimum and 25 characters maximun</h3><br/>
                            <p class='link'>Click here to <a href='registration.php'>registration</a> again.</p>
                        </div>";
                }
                else{
                    $query = "INSERT INTO users (username, email, password, gender) VALUES ('$username','$email','$passwordx','$gender')";
                    $result = mysqli_query($con, $query);
                    if ($result) {
                        echo "<div class='forms_erro'>
                            <h3>You are registered successfully.</h3><br/>
                            <p class='link'>Click here to <a href='login.php'>Login</a></p>
                        </div>";
                    } else {
                        echo "<div class='forms_erro'>
                            <h3>Please input all fieldss, required fields are missing.</h3><br/>
                            <p class='link'>Click here to <a href='registration.php'>registration</a> again.</p>
                        </div>";
                    }
                }
            } 
            else {
        ?>
            <form class="form" action="https://api.web3forms.com/submit" method="post" onsubmit=" return validate()">
                <input type="hidden" name="acces_key" value="b7141668-e278-4d75-bc8f-e1fd6b89ee5d">
                <label> Name </label>
                <input type="text" name="name" placeholder="username" required autocomplete="off">
                <label> Emali </label>
                <input type="email" name="email" placeholder="example@gmil.com" autocomplete="off" required>
                <label> Password </label>
                <input type="password" name="password" placeholder="max=8 and min=22" autocomplete="off" required>  
                <label> Cofirm Password </label>
                <input type="password" name="Cofirm password" placeholder="re-type password" autocomplete="off" required> 
                <div class="radio">
                    <input type="radio" name="gender" value="male"> Male 
                    <input type="radio" name="gender" value="female"> Female
                    <input type="radio" name="gender" value="custom"> Custom
                </div>

                <p id="vert" style="font-family:sans-serif;text-align:center;color:red"></p>
                <input type="submit" id="submit" name="submit" value="Register" class="login-button">
                <p class="link">Already have an account? <a href="authentication/login.php">Login here</a></p>
            </form>
            <?php
                }
            ?>
        </div>
    </section> 

    <!-- Section for AI assistant UI-->
    <section>
        <div>
            <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="bot.css">

            <!-- Include Google Material Icons -->
            <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

            <div id="chatbot-icon" class="chatbot-icon">
                <button class="btn btn-primary" style="background-color: rgb(12, 203, 203); border-radius:50px; height: 60px; width: 62px;" onclick="toggleChat()">
                    <!-- Using Google Material Icon for chat -->
                    <span class="material-icons" style="font-size: 25px; font-family: 'Times New Roman', Times, serif; color: white;">chat</span>
                </button>
            </div>

            <!-- Chatbot Container -->
            <div id="chatbot-container" class="chatbot-container">
                <div class="chat-header">
                    <h5>HRI Bot Assistant</h5>
                    <button class="close" onclick="toggleChat()">&times;</button>
                </div>
                <div id="chat-content" class="chat-content">
                    <div class="message bot-message">Hello!  Welcome to HRI How can I help you today?</div>
                </div>
                <div>
                    <input id="user-input" type="text" class="form-control" placeholder="Ask your question...">
                </div>
            </div>
                <script src="bot.js"></script>
        </div>
    </section>


    <!-- Section for footer -->
    <section class="footer"> 
        <footer>
            <div class="footer-container">
                <div class="footer-section">
                    <h2>Healh Reach International</h2>
                    <p> Leading The Way in Medical Excellence. <br> Providing the best Health Care services Since 2024.</p>
                </div>

                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fa fa-map-marker"></i>  Buea,  South-West,  CMR </li>
                        <li><i class="fa fa-phone"></i> + (237) 012-345-678</li>
                        <li><i class="fa fa-envelope"></i> hri@gmail.com</li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="main.html"> Home </a></li>
                        <li><a href="about/about.html"> About Us </a></li>
                        <li><a href="hospitals/hospitals.html"> Patnership Hospitals </a></li>
                        <li><a href="contact/contacts.html"> Contact </a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fa fa-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="fa fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fa fa-linkedin"></i></a>
                        <a href="#" class="social-icon"><i class="fa fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="footer-bottom">
                <p>&copy; 2024 HRI All rights reserved.</p>
            </div>
        </footer>
    </section>

    <!-- js for media screen -->
    <script src="main.js"></script>


</body>
</html>
