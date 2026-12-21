<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="The website of Felitendo. Still being built. Until then, my projects are on GitHub.">
  <meta name="color-scheme" content="dark">
  <meta name="theme-color" content="#000000">
  <meta property="og:title" content="felo.gg">
  <meta property="og:description" content="The website of Felitendo. Still being built. Until then, my projects are on GitHub.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
<?php if ( is_front_page() ) : ?>
  <link rel="canonical" href="<?php echo esc_url( home_url( '/' ) ); ?>">
<?php endif; ?>
  <link rel="icon" href="<?php echo esc_url( get_theme_file_uri( 'favicon.svg' ) ); ?>" type="image/svg+xml">
  <link rel="preload" href="<?php echo esc_url( get_theme_file_uri( 'fonts/inter.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
  <?php wp_head(); ?>
</head>
<body>
  <?php wp_body_open(); ?>
  <div class="backdrop" aria-hidden="true">
    <span class="mark">felo.gg</span>
    <span class="mark lit">felo.gg</span>
  </div>

  <main>
    <h1>felo.gg</h1>
    <p>The real site is still being built. Until then, you can find my projects on GitHub.</p>

    <ul>
      <li>
        <a href="https://github.com/Felitendo" rel="me">
          <strong>Felitendo</strong>
          <span>My profile and projects</span>
        </a>
      </li>
      <li>
        <a href="https://github.com/LoonixTools">
          <strong>LoonixTools</strong>
          <span>Useful tools for Linux</span>
        </a>
      </li>
      <li>
        <a href="https://github.com/FeloDeck">
          <strong>FeloDeck</strong>
          <span>Plugins for Stream Deck and OpenDeck</span>
        </a>
      </li>
      <li>
        <a href="https://github.com/voicenux">
          <strong>voicenux</strong>
          <span>Voicemod for Linux</span>
        </a>
      </li>
    </ul>
  </main>

  <script>
    // Moves the light over the big wordmark to the pointer.
    const backdrop = document.querySelector(".backdrop");
    addEventListener("pointermove", (event) => {
      if (event.pointerType === "touch") return;
      backdrop.style.setProperty("--x", `${event.clientX}px`);
      backdrop.style.setProperty("--y", `${event.clientY}px`);
      backdrop.classList.add("on");
    });
    document.documentElement.addEventListener("pointerleave", () => backdrop.classList.remove("on"));
  </script>
  <?php wp_footer(); ?>
</body>
</html>
