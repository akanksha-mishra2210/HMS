<?= $this->extend('layouts/master') ?>

<?= $this->section('body-content') ?>
<h2>Login Page</h2>
<?php
if(session()->get("success")) {
    echo "<p style='color:green'>".session()->get("success")."</p>";
}
if(session()->get("error")) {
    echo "<p style='color:red'>".session()->get("error")."</p>";
}
?>
<form action="<?= site_url('save-form') ?>" method="post">
         <!-- defined in routes.php file -->
    <p>      
        Name : <input type="text" name="name" placeholder="Enter your name">
    </p>
    <p>
        Phone : <input type="text" name="phone" placeholder="Enter your phone number">
    </p>
    <p>
        Email : <input type="text" name="email" placeholder="Enter your email">
    </p>
    <p>
        <button type="submit">Login</button>
    </p>
</form>


<table>
    <thead>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
    </thead>

    <tbody>
        <?php if(isset($users) && !empty($users)){
        foreach($users as $user){ ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['phone'] ?></td>
            <td><?= $user['email'] ?></td>
        </tr>
        <?php }
        }
         ?>
    </tbody>
</table>
<?= $pager->links() ?>

<?= $this->endSection() ?>