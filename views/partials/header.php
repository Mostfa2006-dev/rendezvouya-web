<?php
$heading = htmlspecialchars((string) ($pageHeading ?? 'Administration Rendezvouya'), ENT_QUOTES, 'UTF-8');
?>
<div class="admin-page-strip">
    <div class="admin-page-strip-inner">
        <span class="badge badge-danger">BACK OFFICE</span>
        <h1><?= $heading ?></h1>
    </div>
</div>
