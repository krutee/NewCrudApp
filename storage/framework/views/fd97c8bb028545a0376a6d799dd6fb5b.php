<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"> <!-- CSRF for Axios -->

    <title><?php echo e(config('app.name', 'Laravel Vue App')); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

     <!-- Build assets with Vite (JS + CSS) -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js','resources/css/app.css']); ?>
</head>
<body>
    <div id="app" class="container mt-5">
        <h1 class="mb-4">Records Management</h1>
<?php if (! empty(trim($__env->yieldContent('content')))): ?>
        <?php echo $__env->yieldContent('content'); ?>
    <?php else: ?>
        <div id="app">
            <items-component></items-component>
        </div>
    <?php endif; ?>
<!-- Vite will inject the compiled JS (app.js) which mounts the Vue app and registers components -->
</body>
</html>
<?php /**PATH C:\Users\Krutee Verma\CRUD-Final\resources\views/layouts/app.blade.php ENDPATH**/ ?>