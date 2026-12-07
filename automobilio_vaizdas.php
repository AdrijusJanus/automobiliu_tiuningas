<?php

?>
<svg class="vaizdas" viewBox="0 0 400 180">
  <!-- Žemė -->
  <rect x="0" y="162" width="400" height="18" fill="#999"></rect>

  <!-- Kėbulas su langais. Nuleidus pakabą, visa ši grupė pasislenka žemyn -->
  <g transform="translate(0, <?php echo $nuleidimas; ?>)">
    <polygon points="30,135 30,100 60,90 130,85 170,55 270,55 310,85 370,95 375,135"
             fill="<?php echo $kebulo_spalva; ?>" stroke="#333"></polygon>
    <polygon points="142,84 174,61 220,61 220,84" fill="<?php echo $langu_spalva; ?>"></polygon>
    <polygon points="226,61 266,61 300,84 226,84" fill="<?php echo $langu_spalva; ?>"></polygon>
    <rect x="362" y="100" width="10" height="6" fill="#ffffcc"></rect>
    <rect x="30" y="100" width="6" height="8" fill="#cc0000"></rect>
    <circle cx="100" cy="140" r="27" fill="#222"></circle>
    <circle cx="300" cy="140" r="27" fill="#222"></circle>

    <?php if ($spoileris) { ?>
      <rect x="28" y="76" width="45" height="6" fill="<?php echo $spoilerio_spalva; ?>"></rect>
      <rect x="45" y="82" width="4" height="10" fill="<?php echo $spoilerio_spalva; ?>"></rect>
    <?php } ?>
  </g>

  <!-- Ratai (lieka ant žemės) -->
  <circle cx="100" cy="140" r="22" fill="#111"></circle>
  <circle cx="100" cy="140" r="12" fill="<?php echo $ratu_spalva; ?>"></circle>
  <circle cx="300" cy="140" r="22" fill="#111"></circle>
  <circle cx="300" cy="140" r="12" fill="<?php echo $ratu_spalva; ?>"></circle>
</svg>
