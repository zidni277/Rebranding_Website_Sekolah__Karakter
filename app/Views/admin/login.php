<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>
    .login-admin-container {
        max-width: 400px;
        margin: 100px auto;
        padding: 40px;
        background-color: #f4f6f8;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-admin-container h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #2c3e50;
    }

    .login-admin-container form {
        display: flex;
        flex-direction: column;
    }

    .login-admin-container label {
        font-weight: 600;
        margin-bottom: 5px;
        color: #34495e;
    }

    .login-admin-container input {
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccd1d9;
        border-radius: 6px;
        font-size: 1rem;
        transition: border 0.3s ease;
    }

    .login-admin-container input:focus {
        border-color: #3498db;
        outline: none;
    }

    .login-admin-container button {
        background-color: #3498db;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .login-admin-container button:hover {
        background-color: #2980b9;
        box-shadow: 0 4px 12px rgba(41, 128, 185, 0.4);
    }

    .login-admin-error {
        color: #e74c3c;
        text-align: center;
        margin-bottom: 15px;
        font-weight: 600;
    }
</style>

<div class="login-admin-container">
    <h2>Login Admin</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <p class="login-admin-error"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <form action="<?= base_url('admin/login') ?>" method="post">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Login</button>
    </form>
</div>

<?= $this->endSection() ?>
