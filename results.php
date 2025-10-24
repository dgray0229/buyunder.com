<? 
    include 'php/connect.php';
    $query="SELECT * FROM `DOMAINS` ORDER BY RAND()";
    if(!isset($_POST['search'])) $query = "$query LIMIT 30";
    $result=mysqli_query($con, $query);
    
    // [OUTPUT DOMAINS]
    while($row=mysqli_fetch_array($result)){
        $vol = $row['hs-vol'];
        if(str_contains($vol, '-')) $vol = 0;
        $cpc = $row['hs-cpc'];
        if(str_contains($cpc, '-')) $cpc = 0;
        $appraised_value = ceil($row['appraised_value'] * 1.10);
        if($appraised_value < 500 ) $appraised_value = 500;
        $words = str_replace(" ", "</span><span>", $row['words']);
        $name = $row['Domain Name'];
?>
        <span class="domain__row">
            <div class="domain__copy grow">
                <? echo "<a href=/offer.php?dm=$name>$name</a>"; ?>
                <span class="domain__words">
                    <span><? echo $words ?></span>
                </span>
            </div>
            <div class="domain__price">
                <span class='stat flex align-center'>
                    <i>Monthly Searches:</i> 
                    <b><?echo $vol?></b>
                </span>
                <span class='stat flex align-center grow'>
                    <i>Cost-Per-Click:</i> 
                    <b>$<?echo $cpc?></b>
                </span>
                <span class='stat align-center'>
                    <i>Minimum Offer:</i> 
                    <b class='stat-price'>$<?echo number_format($appraised_value) ?>.00</b>
                </span>
            </div>
        </span>
<?
    }
?>