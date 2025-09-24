<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php echo e(route('logincheck')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <input type="email" name="email" placeholder="enter your email"><br>
        <input type="password" name="password" placeholder="enter your password"><br>
        <input type="submit" name="login" value="login">
    </form>
</body>
</html><?php /**PATH C:\xampp\htdocs\testproject\resources\views/login.blade.php ENDPATH**/ ?>