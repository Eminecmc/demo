<!doctype html>
<html>
<head><meta charset="utf-8"></head>
<body>

<?php include 'nav.php'; ?>

<div class="container py-3"></div>
<div id="userInfo"></div>

<div class="container mt-4">
<div id="myCourses"></div>
</div>


<div class="container mt-5">

  <div class="card bg-dark text-light shadow-sm" style="max-width: 700px; margin: auto;">
      <div class="card-header border-secondary">
          <h5 class="mb-0">Canlı Ders Talebi</h5>
      </div>

      <div class="card-body">
          <form id="matchForm" class="d-flex align-items-center gap-2">
              <input 
                id="topic" 
                class="form-control bg-secondary text-light border-0" 
                placeholder="Ders Adı" />

              <button class="btn btn-success">
                Talep Gönder
              </button>
          </form>

          <div id="matchResult" class="mt-3"></div>
          
      </div>
  </div>

</div>

<script src="/public/app.js"></script>
<script>
(async function(){
  await app.checkAuth();
  await app.loadMyPurchases();
  await app.loadMatchForm();
  
})();
</script>
</body>
</html>
