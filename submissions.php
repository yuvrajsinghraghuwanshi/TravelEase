<?php
include("includes/header.php");
include("config.php");

$result = mysqli_query($con, "SELECT * FROM trip");
?>

<div class="container2">
    <h1>All Travel Submissions</h1>

    <table>
        <tr>
            <th>Name</th> <th>Email</th> <th>Phone</th>
            <th>Age</th> <th>Gender</th> <th>Info</th> <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row["name"] ?></td>
            <td><?= $row["email"] ?></td>
            <td><?= $row["phone"] ?></td>
            <td><?= $row["age"] ?></td>
            <td><?= $row["gender"] ?></td>
            <td><?= $row["other"] ?></td>
            <td><?= $row["dt"] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include("includes/footer.php"); ?>
