<html>
    <body>
        <?php
        foreach($query as $row){?>
        <form method="post" action="<?php echo base_url('Myform/myupdate')?>">
            <input type="hidden" name="Id" value="<?php echo $row->Id ?>">
            <input type="text" name="Name" value="<?php echo $row->Name ?>"><br/>
            <input type="text" name="Age" value="<?php echo $row->Age ?>"><br/>
            <input type="text" name="Gender" value="<?php echo $row->Gender ?>"><br/>
            <input type="submit" value="update">
        </form>
        <?php } ?>
    </body>
</html>
