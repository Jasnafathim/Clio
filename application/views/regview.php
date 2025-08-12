<html>
<body>
<a href="<?php echo base_url().'Myform/index'?>">Add new</a>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Edit</th>
        </tr>
        <?php
        foreach($query as $row){ 
            ?>
        <tr>
            <td><?php echo $row->Id;?> </td>
            <td><?php echo $row->Name;?> </td>
            <td><?php echo $row->Age;?> </td>
            <td><?php echo $row->Gender;?> </td>
            <td><a href="<?php echo base_url().'Myform/fetchdata?id='.$row->Id?>">Edit</a></td>
            <td><a href="<?php echo base_url().'Myform/del?id='.$row->Id?>">Delete</a></td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>