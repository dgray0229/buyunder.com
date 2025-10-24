<?php
include 'connect.php';

$query = "SELECT * FROM `DOMAINS` ORDER BY `appraised_value` DESC LIMIT 30";
$result = mysqli_query($con, $query);

while ($row = mysqli_fetch_array($result)) {
    $vol = $row['hs-vol'];
    if (str_contains($vol, '-')) {
        $vol = 0;
    }
    $cpc = $row['hs-cpc'];
    if (str_contains($cpc, '-')) {
        $cpc = 0;
    }
    $appraised_value = ceil($row['appraised_value'] * 1.10);
    if ($appraised_value < 500) {
        $appraised_value = 500;
    }
    $words = str_replace(" ", "</span><span>", $row['words']);
    $name = $row['Domain Name'];
?>
    <div class="premium-domain-card">
        <?php echo "<a href='/offer.php?dm=$name'>$name</a>"; ?>
        <div class="premium-domain-price">Minimum Offer: $<?php echo number_format($appraised_value) ?>.00</div>
        <div class="premium-domain-keywords">
            <span><?php echo $words ?></span>
        </div>
    </div>
<?php
}
?>
