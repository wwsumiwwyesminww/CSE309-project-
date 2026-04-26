<!-------Nusrat Jahan Sumaya, ID:2110096, section 03-->

<?php
$providerId = $_GET['providerId'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Give Review</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        /* Navbar */
        .navbar {
            background: #1e2a38;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            font-weight: bold;
        }

        .nav-right a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
        }

        .nav-right a:hover {
            text-decoration: underline;
        }

        /* Title */
        h2 {
            text-align: center;
            margin-top: 30px;
        }

        /* Form Card */
        form {
            background: white;
            width: 350px;
            margin: 30px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Inputs */
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        /* Button */
        button {
            width: 100%;
            padding: 12px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>

    <script>
        function logout() {
            localStorage.removeItem("role");
        }
    </script>
</head>

<body>
