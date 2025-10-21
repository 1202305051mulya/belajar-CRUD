<?php
include_once("../config.php");

$result = mysqli_query($mysqli, "SELECT * FROM teknisi ORDER BY id DESC");
?>

<html>
<head>
    <title>Daftar Teknisi</title>
</head>

<body>
    <a href="../index.php">Go to Home</a> <!-- link ke home di folder inventori -->
    <br/><br/>
    <a href="add.php">Tambah Teknisi</a><br/><br/>

    <table width='80%' border=1>
        <tr>
            <th>ID</th> <th>Nama</th> <th>Alamat</th> <th>No Tlp</th> <th>Aksi</th>
        </tr>
        <?php  
        while($user_data = mysqli_fetch_array($result)) {         
            echo "<tr>";
            echo "<td>".$user_data['id']."</td>";
            echo "<td>".$user_data['nama']."</td>";
            echo "<td>".$user_data['alamat']."</td>";
            echo "<td>".$user_data['no_tlp']."</td>";
            echo "<td><a href='edit.php?id=".$user_data['id']."'>Edit</a> | <a href='delete.php?id=".$user_data['id']."' onclick=\"return confirm('Yakin mau dihapus?')\">Delete</a></td>";
            echo "</tr>";        
        }
        ?>
    </table>
</body>
</html>

