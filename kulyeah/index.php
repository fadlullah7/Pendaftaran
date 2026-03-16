<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
printf("coba php");
echo("<br>");
echo("sudah dicoba");
echo("<br>");
$i = 1;
$kata = "nomor";
for($i=1;$i<=5;$i++){ if($i%2==1)
echo ("<h1>".$kata. $i. "</h1>");}
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>";
echo "<th>Nomer</th>";
echo "<th>Keterangan</th>";
echo "</tr>";


for ($i = 1; $i <= 5; $i++) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td></td>";
    echo "</tr>";
}

echo "</table>";

?>
<?php
$nama = array(0,"zami","irfan","sharfina","haris","audina");
?>

<table border="1" cellpadding="5" cellspacing="0">
    
    <tr>
        <th>Nomer</th>
        <th>Keterangan</th>
    </tr>

    <?php for ($i = 1; $i <= 5; $i++) { ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $nama[$i] ?></td>
        </tr>
    <?php } ?>

</table>
</body>
</html>


