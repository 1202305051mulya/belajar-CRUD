<html>
<head>
    <title>Add Teknisi</title>
</head>

<body>
    <a href="index.php">Go to Home</a>
    <br/><br/>
<p>Belajar Pemrograman Web</p>
    <form action="add.php" method="post" name="form1">
        <table width="25%" border="0">
            <tr> 
                <td>Nama</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr> 
                <td>Alamat</td>
                <td><input type="text" name="alamat"></td>
            </tr>
            <tr> 
                <td>No Tlp</td>
                <td><input type="text" name="no_tlp"></td>
            </tr>
            <tr> 
                <td></td>
                <td><input type="submit" name="Submit" value="Add"></td>
            </tr>
        </table>
    </form>

    <?php

    // Check If form submitted, insert form data into teknisi table.
    if(isset($_POST['Submit'])) {
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $no_tlp = $_POST['no_tlp'];

        // include database connection file
        include_once("config.php");

        // Insert teknisi data into table
        $result = mysqli_query($mysqli, "INSERT INTO teknisi(nama, alamat, no_tlp) VALUES('$nama', '$alamat', '$no_tlp')");

        // Show message when teknisi added
        echo "Teknisi added successfully. <a href='index.php'>View Teknisi</a>";
    }
    ?>
</body>
</html>
