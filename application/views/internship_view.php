<html>
<body>

    <table border="1">
        <tr>
            <th>Id</th>
            <th>Name</th>
            
            <th>Email</th>
        </tr>
        <?php
        foreach($query as $row){ 
            ?>
        <tr>
            <td><?php echo $row->Id;?> </td>
            <td><?php echo $row->fullname;?> </td>
            <td><?php echo $row->email;?> </td>
            
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>