<!doctype html>
<html>
<head>
  <meta charset="utf-8"><title>Kurslar</title>
  
</head>
<body>

 
<?php include 'nav.php'; ?>


<div class="container py-5">
    <h1 class="text-center mb-5">Kurs Listesi</h1>
    <div id="courses"></div>
</div>

<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
  <div id="liveNotifToast" class="toast text-bg-dark" role="alert">
    <div class="toast-header bg-secondary text-light">
      <strong class="me-auto">Yeni Bildirim</strong>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
    </div>
    <div class="toast-body" id="toastBody"></div>
  </div>
</div>

<script src="/public/app.js"></script>
<script>
(async function(){
  await app.checkAuth();
  await app.loadCourses();
})();

document.addEventListener("DOMContentLoaded", () => {
    app.loadNotifications();
});
</script>

</body>
</html>
