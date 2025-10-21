<?php
include_once("config.php");

if(isset($_POST['update'])) {    
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_tlp = $_POST['no_tlp'];
    
    // update user data
    $result = mysqli_query($mysqli, "UPDATE teknisi SET nama='$nama', alamat='$alamat', no_tlp='$no_tlp' WHERE id=$id");
    
    header("Location: index.php");
}
?>

<?php
$id = $_GET['id'];
 
$result = mysqli_query($mysqli, "SELECT * FROM teknisi WHERE id=$id");
 
while($user_data = mysqli_fetch_array($result)) {
    $nama = $user_data['nama'];
    $alamat = $user_data['alamat'];
    $no_tlp = $user_data['no_tlp'];
}
?>

<html>
<head>
    <title>Edit Teknisi</title>
</head>

<body>
    <a href="index.php">Go to Home</a>
    <br/><br/>
    
    <form name="update_user" method="post" action="edit.php">
        <table border="0">
            <tr> 
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $nama;?>" required></td>
            </tr>
            <tr> 
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $alamat;?>" required></td>
            </tr>
            <tr> 
                <td>No Tlp</td>
                <td><input type="text" name="no_tlp" value="<?php echo $no_tlp;?>" required></td>
            </tr>
            <tr>
                <td><input type="hidden" name="id" value="<?php echo $_GET['id'];?>"></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>
