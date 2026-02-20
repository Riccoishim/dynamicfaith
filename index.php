<?php
include_once("./config/db.php");

function clean_input($data)
{
    return htmlspecialchars(stripslashes(trim($data)));
}

$error_message = [];



if (isset($_POST['members_registration'])) {


    // Initialize an array to store validation errors
    $errors = [];

    // Sanitize inputs
    $name = clean_input($_POST['name'] ?? '');
    $gender = clean_input($_POST['gender'] ?? '');
    $dob = clean_input($_POST['dob'] ?? '');
    $phone = clean_input($_POST['phone'] ?? '');
    $address = clean_input($_POST['address'] ?? '');

    $upload_dir = "uploads/"; // Make sure this folder exists and is writable
    $photo = "";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['photo']['tmp_name'];

        $file_name = basename($_FILES['photo']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // // Create a unique name to avoid file conflicts
        $new_filename = uniqid('cert_', true) . '.' . $file_ext;
        $dest_path = $upload_dir . $new_filename;

        // // Optionally, validate file extension or size here

        if (move_uploaded_file($file_tmp_path, $dest_path)) {
            $photo = $dest_path; // Save the path in DB
        } else {
            echo "Error uploading file.";
            exit;
        }
    } else {
        echo "No photo file uploaded or upload error.";
    }

    // Validation rules
    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters.";
    }

    if ($gender !== "Male" && $gender !== "Female" && $gender !== "Other") {
        $errors[] = "Gender must be 'Male', 'Female', or 'Other'.";
    }

    if (!DateTime::createFromFormat('Y-m-d', $dob)) {
        $errors[] = "Date of Birth must be a valid date.";
    }

    if (!preg_match('/^\d{10,15}$/', $phone)) {
        $errors[] = "Phone number must be between 10 to 15 digits.";
    }

    if (empty($address) || strlen($address) < 5) {
        $errors[] = "Address must be at least 5 characters.";
    }

    // If no errors, insert into DB
    if (empty($errors)) {
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO members (name, gender, dob, phone, address, photo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $gender, $dob, $phone, $address, $photo);

        if ($stmt->execute()) {
            // Redirect to members.php with success flag
            header("Location: members.php?success=1");
            exit();
        } else {
            echo "Database error: " . $stmt->error;
        }


        $stmt->close();
    } else {
        $error_message = $errors;
        // Display validation errors
        // foreach ($errors as $error) {
        //     echo "<p style='color:red;'>$error</p>";
        // }
    }
}
$edit_id = null;
$edit_member = null;

if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $sql = "SELECT * FROM members WHERE id = $edit_id LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $edit_member = $result->fetch_assoc();
    }
}
$errors = [];


if (isset($_POST['update_members'])) {


    $id = intval($_POST['id']);
    $name = clean_input($_POST['name']);
    $gender = clean_input($_POST['gender']);
    $dob = clean_input($_POST['dob']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);

    $photo = $_POST['existing_photo'] ?? "";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "uploads/";
        $file_tmp_path = $_FILES['photo']['tmp_name'];
        $file_name = basename($_FILES['photo']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_filename = uniqid('cert_', true) . '.' . $file_ext;
        $dest_path = $upload_dir . $new_filename;

        if (move_uploaded_file($file_tmp_path, $dest_path)) {
            $photo = $dest_path;
        }
    }


    // Validate like before... certifications
    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters.";
    }

    if ($gender !== "Male" && $gender !== "Female" && $gender !== "Other") {
        $errors[] = "Gender must be 'Male', 'Female', or 'Other'.";
    }

    if (!DateTime::createFromFormat('Y-m-d', $dob)) {
        $errors[] = "Date of Birth must be a valid date.";
    }

    if (!preg_match('/^\d{10,15}$/', $phone)) {
        $errors[] = "Phone number must be between 10 to 15 digits.";
    }

    if (empty($address) || strlen($address) < 5) {
        $errors[] = "Address must be at least 5 characters.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE members SET name=?, gender=?, dob=?, phone=?, address=?, photo=? WHERE id=?");
        $stmt->bind_param("ssssssi", $name, $gender, $dob, $phone, $address, $photo, $id);

        if ($stmt->execute()) {
            echo "member updated successfully!";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_message = $errors;
    }
}

// DELETE OPERATION
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "Member deleted successfully!";
    } else {
        echo "Error deleting member: " . $stmt->error;
    }

    $stmt->close();

    // Refresh page so the deleted student disappears from table
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Faith Ministry</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="top-wrapper">
        <!-- Header -->
        <header class="navbar">
            <div class="logo">
                <img src="images/dfm-logo.png" alt="DFM Logo">
            </div>
            <nav>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#teaching">Lessons</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="#regsection">Subscribe</a></li>
                </ul>
            </nav>
            <a href="members.php" class="btn">View Registered Members</a>
        </header>

        <!-- Hero Section -->
        <section id="hero" class="hero">
            <div class="overlay">
                <h1 id="display">Where Godly Minds Converge <br> & Kingdom Leaders Emerge</h1>
                <p>Access The Full DFM Teaching Library</p>
                <a id="scriptureBtn" class="btn-primary">Get Daily Scripture</a>
            </div>
        </section>
    </div>
    <!-- Teaching Section -->
    <section id="teaching" class="teaching">
        <div class="text">
            <h2>Teaching <span class="highlight">Salvation</span> As A Way Of Life</h2>
            <p>The mission of Dynamic Faith Ministry, is to promote a life of biblical study and learning.
                This is a privilege and responsibility, not a right. Our goal is to develop strong leaders and godly
                thinkers as a community of Judeo-Christian disciples in Yeshua that live by his example.</p>
            <a href="#" class="link">View More &gt;</a>
        </div>
        <div class="image">
            <img src="images/sermon-image.jpg" alt="sermon">
        </div>
    </section>

    <!-- Streaming Section -->
    <section class="streaming">
        <div class="image">
            <img src="images/prayer-bkgd.jpg" alt="sermon">
        </div>
        <div class="text">
            <h3>Dynamic Faith Ministry is</h3>
            <h2>An International <span class="highlight">Christian</span> Platform Dedicated To Developing Godly Leaders
            </h2>
            <p>Dynamic Faith Ministry lectures are ranging from fundamental teachings on
                salvation to various lectures on Hebraic culture. This platform serves as a learning resource center
                that presents the Hebraic position of Torah observance while accepting and demonstrating the revelation
                of Yeshua, the Messiah.</p>
            <a href="#" class="link">View More &gt;</a>
        </div>
    </section>

    <!-- Contact Form -->
    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <p>We’d love to hear from you! Send us your questions, testimonies, or prayer requests.</p>
        <form>
            <input type="text" placeholder="Full Name" required>
            <input type="email" placeholder="Email" required>
            <input type="text" placeholder="Phone">
            <textarea placeholder="Your message..." rows="5" required></textarea>
            <button type="submit">Send</button>
        </form>
    </section>

    <!-- Newsletter -->
    <section id="regsection" class="regsection">
        <h2>Register as a Member here!</h2>
        <p>Stay in touch and receive new teachings, content, and updates from DFM.</p>
        <button id="openModalBtn" type="submit">Sign Up</button>
        <div class="modal" id="registrationModal">

            <div class="container">
                <h3>Member registeration</h3>
                <div class="form-box">
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $edit_member['id'] ?? ''; ?>">

                        <label>Name:</label>
                        <input type="text" name="name" value="<?php echo $edit_member['name'] ?? ''; ?>" required>

                        <label>Gender:</label>
                        <select name="gender" required>
                            <option value="">Select</option>
                            <option value="Male" <?php if (($edit_member['gender'] ?? '') === "Male")
                                echo "selected"; ?>>
                                Male</option>
                            <option value="Female" <?php if (($edit_member['gender'] ?? '') === "Female")
                                echo "selected"; ?>>Female</option>
                            <option value="Other" <?php if (($edit_member['gender'] ?? '') === "Other")
                                echo "selected"; ?>>Other</option>
                        </select>

                        <label>DOB:</label>
                        <input type="date" name="dob" value="<?php echo $edit_member['dob'] ?? ''; ?>" required>

                        <label>Phone:</label>
                        <input type="tel" name="phone" value="<?php echo $edit_member['phone'] ?? ''; ?>" required>

                        <label>Address:</label>
                        <input type="text" name="address" value="<?php echo $edit_member['address'] ?? ''; ?>" required>

                        <label>photo:</label>

                        <?php if (!empty($edit_member['photo'])): ?>
                            <a href="<?php echo $edit_member['photo']; ?>" target="_blank">View current file</a><br>
                            <input type="hidden" name="existing_photo" value="<?php echo $edit_member['photo']; ?>">
                        <?php endif; ?>
                        <input type="file" name="photo" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg"><br>

                        <input type="submit" name="<?php echo $edit_id ? 'update_members' : 'members_registration'; ?>"
                            value="<?php echo $edit_id ? 'Update member' : 'Add member'; ?>">
                    </form>
                    <?php
                    if (!empty($error_message)) {
                        foreach ($error_message as $error) {
                            echo "<p style='color:red;'>$error</p>";
                        }
                    }
                    ?>
                    <button class="closeBtn">&times;</button>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-links">
            <div>
                <h4>Contact</h4>
                <p>Email: info@ecnook.com</p>
                <p>Phone: +123 456 7890</p>
            </div>
        </div>
        <p class="copyright">&copy; 2025 DYNAMIC FAITH MINISTRY. All rights reserved.</p>
    </footer>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const modal = document.getElementById("registrationModal");
            const openBtn = document.getElementById("openModalBtn");
            const closeBtn = modal.querySelector(".closeBtn");

            openBtn.onclick = function () {
                modal.style.display = "flex";
            };

            closeBtn.onclick = function () {
                modal.style.display = "none";
            };

            window.onclick = function (event) {
                if (event.target === modal) {
                    modal.style.display = "none";
                }
            };

            // Auto-open modal only if editing
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('edit_id') || urlParams.has('openModal')) {
                modal.style.display = "flex";
            }
        });

        document.addEventListener("DOMContentLoaded", function () {
            const scriptureBtn = document.getElementById("scriptureBtn");

            // Array of scriptures
            const scriptures = [
                "Psalm 34:4 - I sought the Lord, and he answered me; he delivered me from all my fears",
                "Romans 8:31 - What, then, shall we say in response to these things? If God is for us, who can be against us?",
                "Psalm 118:6 - The Lord is with me; I will not be afraid. What can mere mortals do to me?",
                "Philippians 4:7 - And the peace of God, which transcends all understanding, will guard your hearts and your minds in Christ Jesus.",
                "Philippians 4:19 - And my God will meet all your needs according to the riches of his glory in Christ Jesus.",
                "Romans 8:28 - All things work together for good",
                "1 Thessalonians 5:16 - Rejoice always",
                "Matthew 5:16 - Let your light shine before others",
                "2 Timothy 1:7 - God gave us a spirit not of fear",
                "Joshua 1:9 - Have I not commanded you?Be strong and courageous"
            ];

            scriptureBtn.addEventListener("click", function (e) {
                e.preventDefault(); // stop the link from navigating
                const randomIndex = Math.floor(Math.random() * scriptures.length);
                display.textContent = scriptures[randomIndex];
            });
        });


    </script>
</body>

</html>