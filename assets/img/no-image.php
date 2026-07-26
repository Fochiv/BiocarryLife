<?php
// Génère une image placeholder dynamique
header('Content-Type: image/svg+xml');
echo '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">
  <rect width="400" height="300" fill="#e8f5e9"/>
  <text x="200" y="140" text-anchor="middle" fill="#2d7a2d" font-family="sans-serif" font-size="16">
    BiocarryLife
  </text>
  <text x="200" y="170" text-anchor="middle" fill="#5a7a5a" font-family="sans-serif" font-size="12">
    Image non disponible
  </text>
</svg>';
