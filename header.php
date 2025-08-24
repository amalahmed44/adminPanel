<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<style>
  :root {
    --primary: #6a0572;
    --primary-dark: #4a034e;
    --success: #28a745;
    --warning: #f39c12;
    --danger: #dc3545;
    --bg-light: #f5f6fa;
    --table-stripe: #f9f9f9;
    --white: #ffffff;
    --text-dark: #333333;
    --text-light: #ffffff;
  }

  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: var(--bg-light);
    color: var(--text-dark);
  }

  header {
    position: fixed;
    top: 0;
    left: 220px; /* same as sidebar width */
    right: 0;
    height: 60px;
    background: var(--primary);
    color: var(--text-light);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 30px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    z-index: 1000;
  }

  header .brand {
    font-weight: 700;
    font-size: 1.8rem;
  }

  header .user-info {
    font-size: 1rem;
  }

  header .logout-btn {
    background: var(--danger);
    border: none;
    padding: 6px 14px;
    color: var(--white);
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    transition: background-color 0.3s ease;
  }

  header .logout-btn:hover {
    background: #a71d2a;
  }

  @media (max-width: 768px) {
    header {
      left: 0;
      padding: 0 15px;
    }
  }
</style>

<header>
  <div class="brand">BarberShop System</div>
  <div class="user-info">
    Logged in as: <?= htmlspecialchars($_SESSION['role']) ?>
    <form method="POST" style="display:inline; margin-left: 10px;">
      <button type="submit" name="logout" class="logout-btn">Logout</button>
    </form>
  </div>
</header>

<?php
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
