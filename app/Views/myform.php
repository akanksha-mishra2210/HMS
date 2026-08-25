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