<?php if (!empty($success)): ?>
    <div class="alert success-msg" id="flash-success">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert error-msg" id="flash-error">
        <?php echo $error; ?>
    </div>
<?php endif; ?>