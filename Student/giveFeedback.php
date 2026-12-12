<?php
ob_start();
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $user_type = strtolower($_POST['user-type']); // Lowercase the input for validation
    $feedback = $_POST['feedback'];
    $rating = isset($_POST['rating']) ? $_POST['rating'] : 0;

    if ($user_type !== 'student' && $user_type !== 'company') {
        echo "<div class='alert alert-danger'>Please enter 'Student' or 'Company' as user type.</div>";
    } elseif ($rating == 0) {
        echo "<div class='alert alert-danger'>Please select a star rating.</div>";
    } else {
        require 'db.php';
        $q = "INSERT INTO feedback (fid, name, feedback) VALUES (null, '$name', '$feedback')";
        if (mysqli_query($mysql, $q)) {
            echo "<div class='alert alert-success'>Feedback added successfully!</div>";
            header("Location: welcome.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Insertion failed: " . mysqli_error($mysql) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .feedback-form {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
            width: 450px;
            animation: fadeIn 1.5s ease-in-out;
            text-align: center;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .feedback-form h2 {
            color: #4a4a4a;
            font-size: 24px;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .feedback-form label {
            color: #333;
            font-size: 15px;
            font-weight: 500;
            display: block;
            margin-bottom: 8px;
        }
        .feedback-form input[type="text"],
        .feedback-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }
        .feedback-form textarea:focus,
        .feedback-form input[type="text"]:focus {
            border-color: #9face6;
            box-shadow: 0 0 10px rgba(159, 172, 230, 0.5);
            background-color: #fff;
        }
        .feedback-form textarea {
            height: 120px;
            resize: none;
        }
        .stars {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .star {
            font-size: 30px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .star.filled {
            color: #ffcc00;
        }
        .feedback-form input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #7f7fd5 0%, #86a8e7 50%, #91eae4 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .feedback-form input[type="submit"]:hover {
            background: linear-gradient(135deg, #91eae4 0%, #7f7fd5 100%);
        }
    </style>
</head>
<body>

    <div class="feedback-form">
        <h2>Rate Your Experience</h2>
        <form id="feedbackForm" action="" method="post">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>
            
            <label for="user-type">Enter User Type (Student/Company):</label>
            <input type="text" id="user-type" name="user-type" placeholder="Student or Company" required>
            
            <label for="feedback">Your Feedback:</label>
            <textarea id="feedback" name="feedback" placeholder="Tell us what you think..." required></textarea>

            <label for="rating">Your Rating:</label>
            <div class="stars" id="stars">
                <span class="star" data-rating="1">&#9733;</span>
                <span class="star" data-rating="2">&#9733;</span>
                <span class="star" data-rating="3">&#9733;</span>
                <span class="star" data-rating="4">&#9733;</span>
                <span class="star" data-rating="5">&#9733;</span>
            </div>
            
            <input type="submit" name="submit" value="Send Feedback">
        </form>
    </div>

    <script>
        const stars = document.querySelectorAll('.star');
        let selectedRating = 0;

        // Star rating functionality
        stars.forEach((star, idx) => {
            star.addEventListener('click', () => {
                selectedRating = idx + 1;
                stars.forEach((s, i) => {
                    s.classList.toggle('filled', i <= idx);
                });
            });
        });

        // Attach the selected rating to the form on submit
        document.getElementById('feedbackForm').addEventListener('submit', function(event) {
            const ratingInput = document.createElement('input');
            ratingInput.type = 'hidden';
            ratingInput.name = 'rating';
            ratingInput.value = selectedRating;
            this.appendChild(ratingInput);
        });
    </script>
</body>
</html>