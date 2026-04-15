<?php
include "./layout/header.php";
?>


<nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <form class="d-flex" role="search" method="POST" action="./controller/store.php">
      <input class="form-control me-2" name="name" placeholder="Name"/>
      <input class="form-control me-2" name="address" placeholder="Address" />
      <input class="form-control me-2" name="number" placeholder="Number"/>
      
<select name="payment">
        <option> bkash</option>
        <option> nagad</option>
      </select>
      <button type="submit">Submit</button>
    </form>
  </div>
</nav>
  
<?php
include "./layout/footer.php";
?>