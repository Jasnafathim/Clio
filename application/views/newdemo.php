<center><h1>Welcome to my blog</h1></center>
<?php
foreach($articles as $ar){
    ?>

<h2><?php echo $ar->title; ?></h2>
<p><?php echo $ar->author; ?></p>
<?php
}
?>