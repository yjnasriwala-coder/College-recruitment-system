<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Star Rating Feedback Form</title>
    <style>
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
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .feedback-form h2 {
            text-align: center;
            color: #4a4a4a;
            font-size: 24px;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .feedback-form label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 15px;
            font-weight: 500;
        }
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
        .feedback-form textarea:focus {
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
        .star:hover,
        .star:hover ~ .star {
            color: #ffcc00;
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
        <div class="stars">
            <span class="star" data-rating="1">&#9733;</span>
            <span class="star" data-rating="2">&#9733;</span>
            <span class="star" data-rating="3">&#9733;</span>
            <span class="star" data-rating="4">&#9733;</span>
            <span class="star" data-rating="5">&#9733;</span>
        </div>
        <form action="#" method="post">
            <label for="feedback">Your Feedback:</label>
            <textarea id="feedback" name="feedback" placeholder="Tell us what you think..." required></textarea>
            <input type="submit" value="Send Feedback">
        </form>
    </div>

    <script>
        const stars = document.querySelectorAll('.star');
        stars.forEach((star, idx) => {
            star.addEventListener('click', () => {
                stars.forEach((s, i) => {
                    s.classList.toggle('filled', i <= idx);
                });
            });
        });
    </script>

</body>
</html>
