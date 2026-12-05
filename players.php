<?php
$players = array(
    array("Virat Kohli", "₹15 Crore"),
    array("Rohit Sharma", "₹14 Crore"),
    array("KL Rahul", "₹14 Crore"),
    array("Hardik Pandya", "₹15 Crore"),
    array("Jasprit Bumrah", "₹12 Crore")
);
?>

<html>
<head>
<style>
body {
    text-align: center;
    background-color: #b2ffd9;
}
.box {
    background-color: white;
    width: 600px;
    height: 700px;
    margin: auto;
    padding: 20px;
    border: 2px solid black;
}
h2 {
    background-color: #33adff;
    color: white;
    padding: 10px;
}
th {
    background-color: orange;
    color: white;
}
td {
    background-color: lightblue;
}
table {
    width: 100%;
}
</style>
</head>

<body>

<div class="box">
<h2>INDIAN CRICKET PLAYERS</h2>

<table border="1" cellpadding="10">
<tr>
<th>Sl.No</th>
<th>Player Name</th>
<th>Salary</th>
</tr>

<?php
$i = 1;
foreach ($players as $p) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>$p[0]</td>";
    echo "<td>$p[1]</td>";
    echo "</tr>";
    $i++;
}
?>

</table>
</div>

</body>
</html>
