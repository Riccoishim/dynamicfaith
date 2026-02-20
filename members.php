<?php
include_once("./config/db.php");

$sql = "SELECT * FROM members ORDER BY id DESC";
$result = $conn->query($sql);
$members = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $members[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Members - Dynamic Faith Ministry</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- Navbar -->
    <header class="navbar">
        <div class="logo">
            <img src="images/dfm-logo.png" alt="DFM Logo">
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Lessons</a></li>
                <li><a href="#">Subscribe</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
        <a href="index.php?openModal=1" class="btn">Register Member</a>
    </header>

    <!-- Members Section -->
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="success-message" id="successMsg">
            ✅ Member registered successfully!
        </div>
    <?php endif; ?>
    <section class="members-section">
        <h2>Registered Members</h2>

        <?php if (!empty($members)): ?>
            <table class="members-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $row): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td>
                                <?php if (!empty($row['photo'])): ?>
                                    <img src="<?= $row['photo']; ?>" alt="Photo" class="member-photo">
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="#" class="openModal" data-id="modal-<?= $row['id']; ?>">
                                    <?= htmlspecialchars($row['name']); ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($row['gender']); ?></td>
                            <td><?= htmlspecialchars($row['dob']); ?></td>
                            <td><?= htmlspecialchars($row['phone']); ?></td>
                            <td><?= htmlspecialchars($row['address']); ?></td>
                            <td>
                                <a href="index.php?edit_id=<?= $row['id']; ?>" class="action-btn edit-btn">Edit</a>
                                <a href="index.php?delete_id=<?= $row['id']; ?>"
                                    onclick="return confirm('Are you sure you want to delete this member?');"
                                    class="action-btn delete-btn">Delete</a>
                            </td>
                        </tr>

                        <!-- Modal for this member -->
                        <div id="modal-<?= $row['id']; ?>" class="modal">
                            <div class="member-modal-content">
                                <span class="close-btn" data-id="modal-<?= $row['id']; ?>">&times;</span>
                                <h3><?= htmlspecialchars($row['name']); ?>'s Info</h3>
                                <?php if (!empty($row['photo'])): ?>
                                    <img src="<?= $row['photo']; ?>" alt="Photo" class="member-photo-modal">
                                <?php endif; ?>
                                <p><strong>Gender:</strong> <?= htmlspecialchars($row['gender']); ?></p>
                                <p><strong>Date of Birth:</strong> <?= htmlspecialchars($row['dob']); ?></p>
                                <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']); ?></p>
                                <p><strong>Address:</strong> <?= htmlspecialchars($row['address']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-data">No members found.</p>
        <?php endif; ?>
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
        // Open modal
        document.querySelectorAll('.openModal').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const modalId = link.getAttribute('data-id');
                document.getElementById(modalId).style.display = 'block';
                document.body.classList.add("modal-open");
            });
        });

        // Close modal
        document.querySelectorAll('.close-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const modalId = btn.getAttribute('data-id');
                document.getElementById(modalId).style.display = 'none';
                document.body.classList.remove("modal-open");
            });
        });

        // Close modal if user clicks outside modal-content
        window.addEventListener('click', e => {
            document.querySelectorAll('.modal').forEach(modal => {
                if (e.target === modal) {
                    modal.style.display = 'none';
                    document.body.classList.remove("modal-open");
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const successMsg = document.getElementById("successMsg");
            if (successMsg) {
                setTimeout(() => {
                    successMsg.style.opacity = "0";
                    setTimeout(() => successMsg.remove(), 500); 
                }, 5000); // after 5 seconds
            }
        });
    </script>
</body>

</html>