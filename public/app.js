window.app = {
  async checkAuth(){
    const r = await fetch('/api/auth.php');
    const j = await r.json();
    const user = j.user;
    const ui = document.getElementById('userInfo');
    if(user){
      ui.innerHTML = '<b>'+user.username+'</b> ('+user.role+')';
      document.getElementById('logout').addEventListener('click', async ()=>{
        await fetch('/api/auth.php', {method:'DELETE'}); location.href='/public/login.php';
      });
    } else {
      ui.innerHTML = '<a href="/public/login.php">Login</a>';
    }
  },
  async loadCourses(){
    const r = await fetch('/api/courses.php');
    const courses = await r.json();

    const p = await fetch('/api/my_purchases.php');
    const purchased = await p.json();
    const purchasedIds = purchased.map(x => x.id);

    const div = document.getElementById('courses');
    div.innerHTML = '';

    const row = document.createElement('div');
    row.className = "row row-cols-1 row-cols-md-3 g-4";

    courses.forEach(c => {
        const col = document.createElement('div');
        col.className = "col";

        const alreadyBought = purchasedIds.includes(c.id);

        col.innerHTML = `
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex flex-column">
                <h4 class="card-title">${c.title}</h4>
                <h2 class="pricing-card-title">${c.price} TL</h2>
                <p class="mt-3 mb-4">${c.description}</p>
                ${alreadyBought 
                    ? `<button class="btn btn-secondary mt-auto w-100" disabled>✔ Alındı</button>`
                    : `<button class="btn btn-primary mt-auto w-100 buy-btn" data-id="${c.id}">Satın Al</button>`
                }
            </div>
            <div id="payArea" class="mt-4"></div>
        </div>
        `;

        row.appendChild(col);
    });

    div.appendChild(row);

    // Satın Al event listener
   document.querySelectorAll(".buy-btn").forEach(btn => {
    btn.addEventListener("click", async () => {

        const courseId = btn.dataset.id;
        const payArea = document.getElementById("payArea");

        payArea.innerHTML = `
            <div class="card p-3 mt-3">
                <h5 class="mb-3">Ödeme Bilgileri</h5>

                <input id="cardNum" class="form-control mb-2" placeholder="Kart Numarası">
                <div class="row">
                    <div class="col">
                        <input id="exp" class="form-control mb-2" placeholder="AA/YY">
                    </div>
                    <div class="col">
                        <input id="cvv" class="form-control mb-2" placeholder="CVV">
                    </div>
                </div>

                <button id="payBtn" class="btn btn-success w-100 mt-2">
                    Ödemeyi Tamamla
                </button>
            </div>
        `;

        // --- ÖDEME TAMAMLAMA EVENT ---
        document.getElementById("payBtn").addEventListener("click", async () => {

            // 1) purchase oluştur
            const res = await fetch('/api/purchase.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ courseId })
            });

            const data = await res.json();

            if (!data.ok) {
                alert("❌ Satın alma oluşturulamadı: " + data.error);
                return;
            }

            const purchaseId = data.purchase.id;

            // 2) ödeme simülasyonu
            const pay = await fetch('/api/pay.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ purchaseId, success: true })
            });

            const payResult = await pay.json();

            if (payResult.ok) {
                alert("✔ Ödeme başarılı! Kurs hesabınıza eklendi.");
                payArea.innerHTML = "<div class='alert alert-success'>Ödeme Başarılı ✔</div>";
                app.loadMyPurchases(); // listeyi yenile
            } else {
                alert("❌ Ödeme başarısız!");
            }
        });

    });
});
    
    
  },
  
  async loadMyPurchases() {
    const r = await fetch('/api/my_purchases.php');
    const courses = await r.json();
    const div = document.getElementById('myCourses');

    div.innerHTML = `
      <div class="card bg-dark text-light shadow-sm">
        <div class="card-header border-secondary">
          <h5 class="mb-0">Satın Aldığım Eğitimler</h5>
        </div>
        <ul class="list-group list-group-flush" id="courseList"></ul>
      </div>
    `;

    const list = document.getElementById('courseList');

    courses.forEach((c, i) => {
        const colors = ["primary", "danger", "warning", "info", "success", "purple"];
        const color = colors[i % colors.length];

        const li = document.createElement('li');
        li.className = "list-group-item bg-dark text-light border-secondary";

        li.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-${color} me-3" 
                     style="width:40px; height:40px;"></div>

                <div>
                    <strong>${c.title}</strong>
                    <div class="text-secondary small">${c.description}</div>
                </div>
            </div>
        `;
        list.appendChild(li);
    });
  },
  async loadMatchForm(){
      const form = document.getElementById("matchForm");
      const resultDiv = document.getElementById("matchResult");
      
      if (!form) return;

      form.addEventListener("submit", async (e) => {
          e.preventDefault();

          const topic = document.getElementById("topic").value;
          resultDiv.innerHTML = `<div class="text-secondary">Eşleştiriliyor...</div>`;

          const r = await fetch("/api/match.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ topic })
          });

          const data = await r.json();

          resultDiv.innerHTML = `
            <div class="card bg-dark text-light shadow-sm mt-3 border-secondary">
                <div class="card-body">

                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary me-3" style="width:40px; height:40px;"></div>

                        <div>
                            <strong>${topic}</strong>
                            <div class="text-secondary small">
                                Eğitmen: ${data.notified} 
                            </div>
                        </div>
                    </div>

                    <hr class="border-secondary">


                    <p class="text-success mb-0">
                      ✔ Eğitmen atandı! Canlı ders isteğiniz iletildi.
                    </p>

                </div>
            </div>
          `;
      });
  },

  async loadNotifications() {
        const r = await fetch('/api/instructor-notifications.php');
        const data = await r.json();

        if (!data.ok) return;

        const count = data.unreadCount;
        const notifCount = document.getElementById("notifCount");

        // Sayaç
        if (count > 0) {
            notifCount.textContent = count;
            notifCount.classList.remove("d-none");
        } else {
            notifCount.classList.add("d-none");
        }

        // Liste
        const notifList = document.getElementById("notifList");
        notifList.innerHTML = "";

        data.notifications.forEach(n => {
            const bg = n.read ? "bg-secondary text-light" : "bg-dark text-warning fw-bold";

            const item = document.createElement("li");
            item.className = `dropdown-item  ${bg} notif-item`;
            item.style.cursor = "pointer";
            item.textContent = n.message;
            item.dataset.id = n.id;

            notifList.appendChild(item);

            // Bildirime tıklayınca okundu yap
            item.addEventListener("click", async () => {
                await fetch('/api/notification-read.php', {
                    method: "POST",
                    headers: {"Content-Type": "application/json"},
                    body: JSON.stringify({ id: n.id })
                });

                // Tekrar yükle
                app.loadNotifications();
            });
        });
  },

 
  
};
