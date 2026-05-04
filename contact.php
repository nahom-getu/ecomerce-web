
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Set Up Shoes</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f5f5f5;
      color: #333;
      line-height: 1.6;
      padding-top: 60px; /* for fixed header */
      padding-bottom: 60px; /* for fixed footer */
    }

    /* Header/Nav */
    header {
      position: fixed;
      top: 0;
      width: 100%;
      background-color: #222;
      color: white;
      height: 60px;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.3);
      z-index: 1000;
    }

    nav ul {
      list-style: none;
      display: flex;
    }

    nav ul li {
      margin: 0 20px;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      padding: 8px 12px;
      border-radius: 4px;
      transition: background-color 0.3s ease;
      font-size: 1rem;
    }

    nav ul li a:hover,
    nav ul li a:focus {
      background-color: #555;
      outline: none;
    }

    nav ul li a.active {
      background-color: #0b7dda;
    }

    /* Container */
    .container {
      max-width: 700px;
      background: white;
      margin: 30px auto;
      padding: 30px 40px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #0b7dda;
    }

    p {
      margin-bottom: 30px;
      font-size: 1rem;
      color: #444;
      text-align: center;
    }

    /* Form styles */
    form .form-group {
      margin-bottom: 20px;
    }

    form label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #222;
    }

    form input[type="text"],
    form input[type="email"],
    form textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1.5px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
      font-family: inherit;
      resize: vertical;
      min-height: 100px;
    }

    form input[type="text"]:focus,
    form input[type="email"]:focus,
    form textarea:focus {
      border-color: #0b7dda;
      outline: none;
    }

    .submit-btn {
      display: block;
      width: 100%;
      background-color: #0b7dda;
      color: white;
      border: none;
      padding: 12px;
      font-size: 1.1rem;
      font-weight: 700;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .submit-btn:hover,
    .submit-btn:focus {
      background-color: #084d8a;
      outline: none;
    }

    /* Footer */
    footer {
      position: fixed;
      bottom: 0;
      width: 100%;
      background: #222;
      color: white;
      text-align: center;
      padding: 15px 10px;
      font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 600px) {
      nav ul li {
        margin: 0 10px;
      }
      .container {
        margin: 20px 15px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<header>
  <nav>
    <ul>
      <li><a href="home.html">Home</a></li>
      <li><a href="aboutus.html">About Us</a></li>
      <li><a href="contact.php" class="active">Contact</a></li>
      <li><a href="login.html">Login</a></li>
    </ul>
  </nav>
</header>

<div class="container">
  <h1>Contact Us</h1>
  <p>If you have any questions or concerns, feel free to reach out to us using the form below.</p>

  <form action="submit_contact_form.php" method="POST" novalidate>
    <div class="form-group">
      <label for="name">Your Name</label>
      <input type="text" id="name" name="name" placeholder="Enter your full name" required />
    </div>

    <div class="form-group">
      <label for="email">Your Email</label>
      <input type="email" id="email" name="email" placeholder="Enter your email address" required />
    </div>

    <div class="form-group">
      <label for="message">Your Message</label>
      <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
    </div>

    <button type="submit" class="submit-btn">Send Message</button>
  </form>
</div>

<footer>
  <p>Copyright &copy; 2025 Set up clothes and shoes. All rights reserved.</p>
</footer>

</body>
</html>
