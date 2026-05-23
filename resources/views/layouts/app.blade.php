<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Application')</title>

    <style>
        body{
            margin:0;
            font-family:Segoe UI;
            background:#f4f6f9;
        }

        /* ===== HEADER ===== */
        .header{
            position:fixed;
            top:0;
            left:0;
            right:0;
            height:60px;
            background: #1e293b;
            color:white;
            display:flex;
            align-items:center;
            gap:10px;
            padding:0 20px;
            z-index:1000;
        }

        .logo{
            width:40px;
            height:40px;
            border-radius:50%;
            border:2px solid white;
        }

        /* ===== SIDEBAR ===== */
        .sidebar{
            position:fixed;
            top:60px;
            left:0;
            width:240px;
            height:calc(100vh - 60px);
            background:#0f172a;
            color:white;
            padding:20px;
            z-index:999;
        }

        /* ===== CONTENT ===== */
        .content{
            margin-top:60px;
            margin-left:240px;
            padding:20px;
            min-height:calc(100vh - 60px);
        }

        /* ===== FOOTER ===== */
        .footer{
    background:#0f172a;
    color:#cbd5e1;
    text-align:center;
    padding:20px;
    margin-top:40px;
    margin-left:240px;
}

.footer-text{
    font-size:16px;
    color:white;
    margin-bottom:5px;
    font-weight:500;
}

.footer-copy{
    font-size:13px;
}
.user-menu{
    margin-left:auto;
    background:#334155;
    width:35px;
    height:35px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    cursor:pointer;
}

/* القائمة */
.dropdown{
    display:none;
    position:absolute;
    right:20px;
    top:60px;
    background:white;
    width:150px;
    border-radius:8px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    z-index:9999;
}

.dropdown a,
.dropdown button{
    display:block;
    padding:10px;
    width:100%;
    border:none;
    background:none;
    text-align:left;
    cursor:pointer;
}

.dropdown a:hover,
.dropdown button:hover{
    background:#f1f5f9;
}
    </style>
</head>

<body>

<div class="header">
    <img src="{{ asset('images/logo.png') }}" class="logo">
    <h3>Université 20 Août 1955</h3>
  <div class="user-menu" onclick="toggleMenu()">
    👤
</div>

<div class="dropdown" id="dropdownMenu">
    <a href="/profile">Profile</a>
    <a href="/settings">Settings</a>

    <form method="POST" action="{{ route('autlogin') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>
</div>

@yield('sidebar')

<div class="content">
    @yield('content')
</div>

<div class="footer">
    <p class="footer-text">
        Université 20 Août 1955 - Skikda
    </p>

    <p class="footer-copy">
        © 2026 Tous droits réservés
    </p>
</div>

</div>
<script>
function toggleMenu(){
    let menu = document.getElementById("dropdownMenu");

    if(menu.style.display === "block"){
        menu.style.display = "none";
    }else{
        menu.style.display = "block";
    }
}
</script>


</body>
</html>