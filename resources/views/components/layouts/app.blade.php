<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EcomVoice Analytics - Modern Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="{{ asset('assets/styles.css') }}"/>
</head>
<body>

  <!-- Animated Background -->
  <div class="background-animation">
    <div class="gradient-orb orb-1"></div>
    <div class="gradient-orb orb-2"></div>
    <div class="gradient-orb orb-3"></div>
  </div>

  <!-- Modern Navigation Bar -->
  <nav class="top-nav">
    <div class="nav-left">
      <div class="logo">
        <i class="fas fa-brain"></i>
        <span>EcomVoice</span>
      </div>
      <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search analytics...">
      </div>
    </div>
    
    <ul class="nav-links">
      <li><a href="#" class="active"><i class="fas fa-th-large"></i> Overview</a></li>
      <li><a href="#"><i class="fas fa-chart-line"></i> Sales</a></li>
      <li><a href="#"><i class="fas fa-users"></i> Customers</a></li>
      <li><a href="#"><i class="fas fa-boxes"></i> Inventory</a></li>
    </ul>
    
    <div class="nav-right">
      <button class="icon-btn notification-btn">
        <i class="fas fa-bell"></i>
        <span class="badge">3</span>
      </button>
      <button class="icon-btn settings-btn">
        <i class="fas fa-cog"></i>
      </button>
      <div class="user-profile">
        <img src="https://i.pravatar.cc/150?img=33" alt="User" />
        <div class="user-info">
          <span class="user-name">John Doe</span>
          <span class="user-role">Admin</span>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main 30/70 Split Container -->
  <div class="split-container">

    <!-- LEFT PANEL: AI Voice Assistant (30%) -->
   

    @livewire('components.chat')
        
    <!-- RIGHT PANEL: Analytics Dashboard (70%) -->
    <main class="dashboard-panel">
      
      {{ $slot }}

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="{{asset('assets/script.js') }}"></script>
</body>
</html>
