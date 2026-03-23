<?php include 'views/header.php';?>
<div class="container"> 
    <div class="banner"> 
        <div class="pro-pic">
            
        </div>
        <div class="banner-name"> 
            <?= $_SESSION['firstname']." ".$_SESSION['lastname'];?>
        </div>
    </div>
    
    <div class="post-container">
        <form id="post-form" action="models/add_post.php" method="POST"> 
            <textarea id="post-text" name="post-text" placeholder="What's on your mind?"></textarea>
            <input type="submit" id="post-btn" value="post">
        </form> 
        <div class="account-post">
            <?php include 'models/load_account_post.php';?>
        </div>
    </div> 
     </div>

       

<h1> Profile Page </h1>
<?php include 'views/footer.php';?>
