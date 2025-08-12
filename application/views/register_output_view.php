<html>
<body>
<a href="<?php echo base_url().'Register/index'?>">Add new</a>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Place</th>
            <th>Qualification</th>
            <th>Program</th>
            <th>edit</th>
        </tr>
        <?php
        foreach($query as $row){ 
            ?>
        <tr>
            <td><?php echo $row->Id;?> </td>
            <td><?php echo $row->fullname;?> </td>
            <td><?php echo $row->email;?> </td>
            <td><?php echo $row->phone;?> </td>
            <td><?php echo $row->place;?> </td>
            <td><?php echo $row->qualification;?> </td>
            <td><?php echo $row->program;?> </td>
            <td><a href="<?php echo base_url().'Register/fetchdata?id='.$row->Id?>">Edit</a></td>
            <td><a href="<?php echo base_url().'Register/del?id='.$row->Id?>">Delete</a></td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>