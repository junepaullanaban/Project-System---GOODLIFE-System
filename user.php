
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goodlife Memorial Chapel</title>
    <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="PaymentProcessing.css">
    <script src="script.js" defer></script> <!-- External JS file -->
    <style>
        /* Notification styles */
        .notification-bell {
            position: absolute;
            top: 97px;
            right: 20px;
            font-size: 40px;
            cursor: pointer;
            z-index: 1000; /* Ensures it appears in front of other elements */
        }

        .notification-bell .badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: red;
            color: white;
            border-radius: 50%;
            padding: 5px;
            font-size: 12px;
        }

        .notifications {
            display: none;
            position: fixed;
            top: 97px;
            right: 20px;
            width: 250px;
            background-color: #fff;
            box-shadow: 0px 4px 6px rgba(0,0,0,0.1);
            padding: 10px;
            z-index: 999; /* Keeps it above other elements */
        }

        .notification-item {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-bell.active .badge {
            background-color: green;
        }

        /* Simple banner styling */
        .welcome-banner {
            background-color: #386A9C;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .welcome-message {
            margin: 0;
            font-size: 28px;
        }
    </style>
</head>
<body>
    <!-- User notifications bell -->
    <div class="notification-bell" id="bell">
        <span>&#128276;</span>
        <span class="badge" id="badge">0</span>
    </div>

    <div class="notifications" id="notifications">
        <!-- Notifications will be listed here -->
    </div>

    <!-- Welcome banner section -->
    <div class="welcome-banner">
        <p class="welcome-message" id="welcome-message">Welcome to Goodlife Savings, <?php echo $username; ?>!</p>
    </div>

    <div class="v2201_3">
        <div class="v2201_19"></div>
        <div class="v2201_29"></div>
        <span class="v2201_83">User</span>
        <div class="name"></div>
        <img class="v2201_81 Usericon" src="image.png" alt="User Icon" />
        <div class="v2201_14"></div>
        <span class="v2201_25">Goodlife</span>
        <span class="v26_147">My Dashboard</span>
        <span class="v2201_45"></span>
        <div class="v2201_46"></div>
        <div class="name"></div>

        <!-- Logout Button -->
    <div class="logout-container">
        <button class="logout-btn" id="logout-btn">Logout</button>
    </div>
</div>

      <!-- Dashboard section -->
<div class="dashboard-section">
    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <!-- Account Balance Card -->
        <div class="card" onclick="redirectToPage('account-balance.html')">
            <div class="card-header">
                <i class="fa fa-wallet"></i>
                <h3>Account Balance</h3>
            </div>
            <div class="card-body">
                <p>₱1,250.00</p>
            </div>
        </div>
        <!-- Recent Transactions Card -->
        <div class="card" onclick="redirectToPage('paymenthistory.php')">
            <div class="card-header">
                <i class="fa fa-credit-card"></i>
                <h3>Recent Transactions</h3>
            </div>
            <div class="card-body">
                <p>5 transactions this week</p>
            </div>
        </div>
        <!-- Announcements Card -->
        <div class="card" onclick="redirectToPage('receive.html')">
            <div class="card-header">
                <i class="fa fa-bullhorn"></i>
                <h3>Announcements</h3>
            </div>
            <div class="card-body">
                <p>2 unread announcements</p>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    function redirectToPage(pageUrl) {
        window.location.href = pageUrl;
    }
</script>

        
        <!-- Clickable buttons or links -->
        <span class="v2201_47" id="Payment History">Payment History </span>
        <span class="v2201_49" id="paymentprocessing">Payment Processing</span>
        <div class="name"></div>
        <span class="v2201_53" id="announcement-btn">Announcements</span>
        <span class="v2201_54" id="Settings">Settings</span>
        <span class="v2201_57" id="evaluation-btn">Evaluation</span>

        <div class="name"></div>
        <div class="name"></div>
        <div class="name"></div>
        <div class="name"></div>
        <div class="name"></div>
        <div class="name"></div>
        <div class="name"></div>
    </div>

    <style>
/* Overall Dashboard Section */
.dashboard-section {
    margin-left: 280px;  /* Adjust based on sidebar width */
    margin-top: -937px;
    padding: 30px;
    background-color: #f7f7f7;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: calc(100% - 280px); /* Adjust width to fit remaining space after sidebar */
    max-width: 1300px;
    box-sizing: border-box;
    opacity: 0;
    animation: fadeIn 0.8s ease forwards;
}

/* Fade In Effect */
@keyframes fadeIn {
    0% {
        opacity: 0;
    }
    100% {
        opacity: 1;
    }
}

/* Dashboard Cards Grid */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

/* Card Styles */
.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    opacity: 0;
    animation: cardFadeIn 0.5s ease forwards;
}

/* Card Fade In Animation */
@keyframes cardFadeIn {
    0% {
        transform: translateY(50px);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Card Hover Effect */
.card:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

/* Card Header */
.card-header {
    background-color: #386A9C;
    color: white;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 20px;
    border-radius: 12px 12px 0 0;
}

.card-header i {
    font-size: 26px;
}

/* Card Body */
.card-body {
    padding: 20px;
    color: #333;
    font-size: 16px;
}

.card-body p {
    margin: 0;
    font-weight: 500;
    font-size: 18px;
}

/* Action Buttons */
.dashboard-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: space-between;
    margin-top: 40px;
}

.dashboard-btn {
    background-color: #1e88e5;
    color: white;
    padding: 15px 25px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s ease;
    text-align: center;
    flex-shrink: 0;
}

.dashboard-btn:hover {
    background-color: #1565c0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .dashboard-section {
        width: 100%;
        margin-left: 0;
    }

    .dashboard-cards {
        grid-template-columns: 1fr;
    }

    .dashboard-buttons {
        flex-direction: column;
    }
}

/* Styling for the Logout Button */
.logout-container {
    position: absolute; /* Places the logout button in a fixed position */
    top: 590px; /* Adjust to position where you'd like the button */
    left: 95px; /* Align to the right of the user section */
}

.logout-btn {
    background-color: #e74c3c; /* Red color for logout */
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 16px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.logout-btn:hover {
    background-color: #c0392b; /* Darker red when hovered */
}
</style>
    <script>
        const bell = document.getElementById("bell");
        const notificationsContainer = document.getElementById("notifications");
        const badge = document.getElementById("badge");

        // Fetch notifications from localStorage
        let notifications = JSON.parse(localStorage.getItem('userNotifications')) || [];

        // Display notifications in the dropdown
        function displayNotifications() {
            notificationsContainer.innerHTML = '';
            notifications.forEach(notification => {
                const div = document.createElement('div');
                div.classList.add('notification-item');
                div.textContent = notification;
                notificationsContainer.appendChild(div);
            });
        }

        // Update the badge count
        function updateBadge() {
            const unreadCount = notifications.length;
            badge.textContent = unreadCount;
            if (unreadCount > 0) {
                bell.classList.add('active');
            } else {
                bell.classList.remove('active');
            }
        }

        // Toggle notification dropdown when clicking the bell
        bell.addEventListener("click", function() {
            notificationsContainer.style.display = notificationsContainer.style.display === 'block' ? 'none' : 'block';
        });

        // Initial badge update and notification rendering
        updateBadge();
        displayNotifications();

        // Function to set the user's name in localStorage
        function setUserName() {
            const userName = prompt("Please enter your name: ");
            if (userName) {
                localStorage.setItem("userName", userName);
                updateWelcomeMessage(userName);
            }
        }

        // Function to update the welcome message
        function updateWelcomeMessage(name) {
            const welcomeMessage = document.getElementById("welcome-message");
            welcomeMessage.textContent = `Welcome to Goodlife Savings, ${name}!`;
        }

        // Check if the user's name is already stored
        const storedName = localStorage.getItem("userName");

        if (storedName) {
            updateWelcomeMessage(storedName);
        } else {
            // If no name is found, prompt the user to enter their name
            setUserName();
        }

        // Add click event listeners to the buttons or links and redirect to corresponding pages
        document.getElementById('Payment History').addEventListener('click', function() {
            window.location.href = 'paymenthistory.php';  // Redirects to the payment history page
        });

        document.getElementById('paymentprocessing').addEventListener('click', function() {
            window.location.href = 'paymentprocessing.html';  // Redirects to the payment processing page
        });

        document.getElementById('announcement-btn').addEventListener('click', function() {
            window.location.href = 'receive.html';  // Redirects to the announcements page
        });

        document.getElementById('Settings').addEventListener('click', function() {
            window.location.href = 'settings.html';  // Redirects to the settings page
        });

        document.getElementById('evaluation-btn').addEventListener('click', function() {
            window.location.href = 'evaluation.html';  // Redirects to the evaluation page
        });
    </script>
</body>
</html>
