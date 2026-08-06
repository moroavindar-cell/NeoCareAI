<div class="topbar">

    <!-- Left Side -->

    <div class="topbar-left">

        <div class="page-info">

            <h1>Dashboard</h1>

            <p>
                Real-time overview of neonatal incubators and AI monitoring.
            </p>

        </div>

    </div>

    <!-- Right Side -->

    <div class="topbar-right">

        <!-- Search -->

        <div class="search-box">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="searchInput"
                placeholder="Search patients, incubators...">

        </div>

        <!-- Notification -->

        <button class="icon-btn" id="notificationButton">

            <i class="fa-regular fa-bell"></i>

            <!-- يظهر فقط عند وجود إشعار -->

            <span
                id="notificationBadge"
                class="notification-badge">

                3

            </span>

        </button>

        <!-- Settings -->

        <button class="icon-btn">

            <i class="fa-solid fa-gear"></i>

        </button>

        <!-- User -->

        <div class="profile">

            <img
                src="assets/images/doctor.jpg"
                alt="Doctor">

            <div>

                <h4>Dr. Admin</h4>

                <small>Neonatal Specialist</small>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded",()=>{

    const badge=document.getElementById("notificationBadge");

    // إذا لم توجد إشعارات لا نظهر الرقم

    let unread=0;

    if(unread>0){

        badge.classList.add("show");

        badge.innerHTML=unread;

    }else{

        badge.classList.remove("show");

    }

});

</script>