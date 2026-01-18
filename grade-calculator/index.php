<?php include 'include/header.php'; ?>

    <div class="container-fluid">
    <div style="margin-top: 40px;">
    <h1 style="text-align: center; color: #6A33D3; margin: 0; padding: 0;">Grade calculator</h1>
    <div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 6px 6px 10px 0px #6A33D3; max-width: 500px ; margin: auto;" >
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
    <div class="form-group">
    <input class="form-control" type="number" placeholder="Your marks" name="first">
    </div>
    <div class="form-group">
    <input class="form-control" type="number" placeholder="Total marks" name="second">
    </div>

    
    <div class="form-group">
        <button class="btn btn-success btn-lg" type="submit" name="submit">Calculate</button>
    </div>
    <?php require 'backend/logic.php'; ?>
</form>
</div>
</div>
</div>


 <?php include 'include/footer.php'; ?>