<?php
session_start();

// Если пользователь не авторизован — отправляем на регистрацию
if (!isset($_SESSION['user_id'])) {
  header('Location: register.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Illuminos</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <!-- Header -->
  <div class="header">
    <a href="index.php">
      <img class="logo" src="assets/img/logo.svg" alt="Illuminos Logo" />
    </a>
    <div class="header__nav">
      <a href="index.php">
        <h3>MAIN</h3>
      </a>
      <a href="series.html">
        <h3>SERIES</h3>
      </a>
      <a href="films.html">
        <h3>FILMS</h3>
      </a>
    </div>
    <div class="header__user">
      <a href="user.html">
        <img src="assets/img/user.svg" alt="User" />
      </a>
    </div>
  </div>

  <!-- Banner -->
  <div class="banner" style="background-image: url('assets/img/banner.svg')">
    <div class="banner__title">
      <h1>ARCANE</h1>
      <h2>League of Legends</h2>
    </div>
    <div class="banner__bottom">
      <div class="banner__bottom_desc">
        <h3 class="banner__bottom_desc_title">PLOT</h3>
        <h3 class="banner__bottom_desc_text">
          Arcane dives into the delicate balance between the rich, utopian
          city of Piltover and the seedy, oppressed underground of Zaun.
          Known across Runeterra as the "city of progress," many of the most
          brilliant minds call these cities home. Read More
        </h3>
        <button>
          <h3>Learn More</h3>
        </button>
        <button>
          <h3>Add to Watch List</h3>
        </button>
      </div>
      <div class="banner__bottom_side">
        <h3>WATCH TEASER AND TRAILER</h3>
        <img src="assets/img/teaserArc.svg" alt="Teaser" />
        <img src="assets/img/trailerArc.svg" alt="Trailer" />
      </div>
    </div>
  </div>

  <!-- Films Section -->
  <div class="films">
    <h3 class="title">Popular on Illuminos</h3>
    <div class="list">
      <img src="assets/img/squidGame.svg" alt="Squid Game" />
      <img src="assets/img/euphoria.svg" alt="Euphoria" />
      <img src="assets/img/arcane.svg" alt="Arcane" />
      <img src="assets/img/witcher.svg" alt="The Witcher" />
    </div>

    <h3 class="title">Watch now</h3>
    <div class="list">
      <img src="assets/img/squidGame.svg" alt="Squid Game" />
      <img src="assets/img/euphoria.svg" alt="Euphoria" />
      <img src="assets/img/arcane.svg" alt="Arcane" />
      <img src="assets/img/witcher.svg" alt="The Witcher" />
    </div>

    <h3 class="title">drama</h3>
    <div class="list">
      <img src="assets/img/squidGame.svg" alt="Squid Game" />
      <img src="assets/img/euphoria.svg" alt="Euphoria" />
      <img src="assets/img/arcane.svg" alt="Arcane" />
      <img src="assets/img/witcher.svg" alt="The Witcher" />
    </div>

    <h3 class="title">horror</h3>
    <div class="list">
      <img src="assets/img/squidGame.svg" alt="Squid Game" />
      <img src="assets/img/euphoria.svg" alt="Euphoria" />
      <img src="assets/img/arcane.svg" alt="Arcane" />
      <img src="assets/img/witcher.svg" alt="The Witcher" />
    </div>
  </div>

  <!-- Sign Section -->
  <div class="sign">
    <div class="sign__bottom">
      <div class="sign__bottom_sub">
        <h3>Select Subscription traffic</h3>
        <button id="open-basic" class="plan-btn">BASIC</button>
        <button id="open-premium" class="plan-btn">PREMIUM</button>
      </div>
      <div class="sign__bottom_row even-row">
        <h3>Price after free month ends on xx/xx/xx</h3>
        <div>
          <h3>EUR7.99</h3>
          <h3>EUR11.99</h3>
        </div>
      </div>
      <div class="sign__bottom_row odd-row">
        <h3>Price after free month ends on xx/xx/xx</h3>
        <div>
          <h3>EUR7.99</h3>
          <h3>EUR11.99</h3>
        </div>
      </div>
      <div class="sign__bottom_row even-row">
        <h3>Price after free month ends on xx/xx/xx</h3>
        <div>
          <h3>EUR7.99</h3>
          <h3>EUR11.99</h3>
        </div>
      </div>
      <div class="sign__bottom_row odd-row">
        <h3>Price after free month ends on xx/xx/xx</h3>
        <div>
          <h3>EUR7.99</h3>
          <h3>EUR11.99</h3>
        </div>
      </div>
      <div class="sign__bottom_row even-row">
        <h3>Price after free month ends on xx/xx/xx</h3>
        <div>
          <h3>EUR7.99</h3>
          <h3>EUR11.99</h3>
        </div>
      </div>
      <div class="sign__bottom_row odd-row">
        <h3>Price after free month ends on xx/xx/xx</h3>
        <div>
          <h3>EUR7.99</h3>
          <h3>EUR11.99</h3>
        </div>
      </div>
      <div class="sign__bottom_row even-row">
        <h3>Price after free month ends on xx/xx/xx</h3>
        <div>
          <h3>EUR7.99</h3>
          <h3>EUR11.99</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Subscription Modal -->
  <div id="subscription-modal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
      <span class="modal-close-button" data-modal="subscription">&times;</span>
      <h2 id="subscription-title">Subscription</h2>
      <p>You have selected a tariff:<strong id="selected-plan"></strong></p>

      <form id="payment-form">
        <label for="card-number">Card number:</label>
        <input type="text" id="card-number" placeholder="1234 5678 9012 3456" required />

        <div class="form-row">
          <div>
            <label for="expiry">Validity period:</label>
            <input type="text" id="expiry" placeholder="ММ/ГГ" required />
          </div>
          <div>
            <label for="cvv">CVV:</label>
            <input type="text" id="cvv" placeholder="123" required />
          </div>
        </div>

        <button type="submit">Pay for a subscription</button>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <div class="footer__top">
      <img src="assets/img/footerLogo.svg" alt="Illuminos" />
      <div class="footer__top_social">
        <img src="assets/img/facebook.svg" alt="Facebook" />
        <img src="assets/img/twi.svg" alt="Twitter" />
        <img src="assets/img/apple.svg" alt="Apple" />
      </div>
    </div>
    <div class="footer__bottom">
      <p>ILLUMINOS® | 2025</p>
    </div>
  </div>

  <script src="script.js"></script>
</body>

</html>