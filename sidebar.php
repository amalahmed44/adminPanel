<style>
  aside.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 220px;
    height: 100vh;
    background: var(--primary);
    color: var(--white);
    padding: 80px 20px 20px; /* top padding accounts for header height */
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    box-shadow: 2px 0 6px rgba(0,0,0,0.1);
    overflow-y: auto;
    z-index: 1001;
  }

  aside.sidebar nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  aside.sidebar nav ul li {
    margin-bottom: 20px;
  }

  aside.sidebar nav ul li a {
    color: var(--white);
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    display: block;
    padding: 8px 12px;
    border-radius: 6px;
    transition: background-color 0.3s ease;
  }

  aside.sidebar nav ul li a:hover,
  aside.sidebar nav ul li a.active {
    background: var(--primary-dark);
  }

  @media (max-width: 768px) {
    aside.sidebar {
      width: 60px;
      padding: 80px 10px 20px;
    }
    aside.sidebar nav ul li a {
      font-size: 0;
      padding: 8px 0;
      text-align: center;
    }
    aside.sidebar nav ul li a:hover,
    aside.sidebar nav ul li a.active {
      background: var(--primary-dark);
    }
  }
</style>

<aside class="sidebar">
  <nav>
    <ul>
      <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="services.php" class="<?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : '' ?>">Services</a></li>
      <li><a href="users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">Users</a></li>
      <li><a href="appointments.php" class="<?= basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : '' ?>">Appointments</a></li>
      <li><a href="schedules.php" class="<?= basename($_SERVER['PHP_SELF']) == 'schedules.php' ? 'active' : '' ?>">Schedules</a></li>
    </ul>
  </nav>
</aside>
