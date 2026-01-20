<?php
session_start();
$isLoggedIn = isset($_SESSION["kullanici_adi"]);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Find Your Friend</title>
    <link rel="stylesheet" href="style2.css" />
    <script src="java2.js"></script>
    <script src="https://kit.fontawesome.com/8b8df1d4a6.js" crossorigin="anonymous"></script>
  </head>
  <body>
    <main>
      <header>
        <div>
          <i class="fa-solid fa-camera"></i>
          <span>Ready to Explore?</span>
        </div>
      </header>

      <nav>
    <a href="#camping"><i class="fa-regular fa-folder"></i><span>Camping</span></a>
    <a href="#running"><i class="fa-solid fa-video"></i><span>Running</span></a>
    <a href="#travel"><i class="fa-solid fa-store"></i><span>Travel</span></a>

    <?php if($isLoggedIn): ?>
        <a href="profile.php"><i class="fa-solid fa-user"></i><span>Profile</span></a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
    <?php else: ?>
        <a href="giris.php"><i class="fa-solid fa-circle-info"></i><span>Login</span></a>
    <?php endif; ?>
</nav>


      <section id="camping">
        <div>
          <h2><i class="fa-regular fa-folder"></i><span>Camping</span></h2>
          <span>
            Want to camp but not alone? Join others who love the crackling fire,
            starry skies, and late-night stories. Find your camp crew and pitch
            your tent together.
          </span>

          <?php if($isLoggedIn): ?>
            <button onclick="window.location.href='events.php?type=camping'">See Camping Events</button>

          <?php else: ?>
            <button onclick="window.location.href='giris.php'">Login to Join</button>
          <?php endif; ?>
        </div>
      </section>

      <section id="running">
        <div>
          <h2><i class="fa-solid fa-video"></i><span>Running</span></h2>
          <span>
            Running solo gets boring, right? Meet people who keep your pace,
            hype you up, and push you to finish that extra mile.
          </span>

          <?php if($isLoggedIn): ?>
            <button onclick="window.location.href='events.php?type=running'">See Running Events</button>
          <?php else: ?>
            <button onclick="window.location.href='giris.php'">Login to Join</button>
          <?php endif; ?>
        </div>
      </section>

      <section id="travel">
        <div>
          <h2><i class="fa-solid fa-store"></i><span>Travel</span></h2>
          <span>
            Traveling is better when you share the memories. Connect with
            wanderers who never say no to adventure.
          </span>

          <?php if($isLoggedIn): ?>
            <button onclick="window.location.href='events.php?type=travel'">See Travel Events</button>
          <?php else: ?>
            <button onclick="window.location.href='giris.php'">Login to Join</button>
          <?php endif; ?>
        </div>
      </section>

    </main>
  </body>
</html>
