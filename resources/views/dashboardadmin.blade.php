<!-- resources/views/dashboardadmin.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f4f7fc;
        }

       

        .logout-btn{
            position:fixed;
            top:30px;
            right:40px;
            z-index:9999;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:16px 30px;
            background:#673ab7;
            color:white;
            border-radius:18px;
            text-decoration:none;
            font-size:18px;
            font-weight:700;
            transition:0.25s;
            box-shadow:
            0 8px 20px rgba(103,58,183,0.3);
        }

        .logout-btn:hover{
            background:#c62828;
            transform:translateY(-2px);
        }

        /* ================= CONTAINER ================= */

        .container{
            padding:40px;
        }

        .dashboard-title{
            margin-bottom:35px;
        }

        .dashboard-title h1{
            font-size:40px;
            color:#222;
            margin-bottom:5px;
        }

        .dashboard-title p{
            color:#777;
            font-size:16px;
        }

        /* ================= CARDS ================= */

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
            margin-bottom:40px;
        }

        .card{
            position:relative;
            overflow:hidden;
            border-radius:20px;
            padding:30px;
            color:white;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .card::before{
            content:'';
            position:absolute;
            width:180px;
            height:180px;
            background:rgba(255,255,255,0.1);
            border-radius:50%;
            top:-60px;
            right:-60px;
        }

        .green{
            background:linear-gradient(135deg,#43a047,#2e7d32);
        }

        .orange{
            background:linear-gradient(135deg,#fb8c00,#ef6c00);
        }

        .red{
            background:linear-gradient(135deg,#e53935,#b71c1c);
        }

        .card h2{
            font-size:60px;
            margin-bottom:10px;
        }

        .card p{
            font-size:20px;
            font-weight:500;
        }

        .card i{
            position:absolute;
            right:25px;
            bottom:20px;
            font-size:70px;
            opacity:0.3;
        }

        /* ================= TABLE ================= */

        .table-container{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .table-header{
            padding:25px 30px;
            border-bottom:1px solid #eee;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .table-header h3{
            font-size:24px;
            color:#333;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#5e35b1;
            color:white;
        }

        thead th{
            padding:18px;
            text-align:left;
            font-size:15px;
        }

        tbody td{
            padding:20px 18px;
            border-bottom:1px solid #eee;
            font-size:15px;
            color:#444;
        }

        tbody tr{
            transition:.3s;
        }

        tbody tr:hover{
            background:#f8f5ff;
        }

        /* ================= BADGE ================= */

        .badge{
            padding:8px 15px;
            border-radius:30px;
            font-size:13px;
            font-weight:600;
            display:inline-block;
        }

        .badge-user{
            background:#e3f2fd;
            color:#1565c0;
        }

        .badge-admin{
            background:#fff3e0;
            color:#ef6c00;
        }

        .badge-super{
            background:#ede7f6;
            color:#5e35b1;
        }

        /* ================= BUTTON ================= */

        .actions{
            display:flex;
            gap:10px;
        }

        .btn{
            border:none;
            padding:10px 16px;
            border-radius:10px;
            cursor:pointer;
            font-size:14px;
            font-weight:600;
            transition:.3s;
            color:white;
        }

        .btn-edit{
            background:#43a047;
        }

        .btn-edit:hover{
            background:#2e7d32;
        }

        /* ================= MODAL ================= */

        .modal{
            display:none;
            position:fixed;
            inset:0;
            background:rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center;
            z-index:1000;
        }

        .modal-content{
            width:420px;
            background:white;
            border-radius:20px;
            padding:35px;
            position:relative;
        }

        .close{
            position:absolute;
            right:20px;
            top:15px;
            font-size:28px;
            cursor:pointer;
        }

        .modal h2{
            margin-bottom:25px;
            color:#5e35b1;
        }

        .form-group{
            margin-bottom:20px;
        }

        .form-group label{
            display:block;
            margin-bottom:10px;
            font-weight:500;
        }

        .form-group select{
            width:100%;
            padding:14px;
            border-radius:10px;
            border:1px solid #ddd;
        }

        .btn-save{
            width:100%;
            padding:15px;
            border:none;
            background:#5e35b1;
            color:white;
            border-radius:12px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
        }

        .btn-save:hover{
            background:#452287;
        }

        @media(max-width:768px){

            .container{
                padding:20px;
            }

            .navbar{
                padding:0 20px;
            }

            .table-container{
                overflow-x:auto;
            }

            table{
                min-width:700px;
            }

            .actions{
                flex-direction:column;
            }

            .modal-content{
                width:95%;
            }

        }

    </style>

</head>

<body>

<div style="padding:20px; text-align:right;">

    <a href="/logout" class="logout-btn">
        Logout
    </a>

</div>

<div class="container">

    <!-- TITLE -->
    <div class="dashboard-title">

        <h1>Dashboard</h1>

        <p>
            Monitor users and orders
        </p>

    </div>

    <!-- CARDS -->
    <div class="cards">

        <!-- USERS -->
        <div
            class="card green"
            onclick="showTable('users')"
            style="cursor:pointer;"
        >

            <h2>{{ $users->where('role_id', 1)->count() }}</h2>

            <p>Total Users</p>

            <i class="fa-solid fa-users"></i>

        </div>

        <!-- ORDERS -->
        <div
            class="card orange"
            onclick="showTable('orders')"
            style="cursor:pointer;"
        >

            <h2>{{ $totalOrders }}</h2>

            <p>Total Orders</p>

            <i class="fa-solid fa-cart-shopping"></i>

        </div>

        <!-- ACTIVITY -->
        <div
            class="card red"
            onclick="showTable('activity')"
            style="cursor:pointer;"
        >

            <h2>{{ $totalLogs }}</h2>

            <p>Activity Logs</p>

            <i class="fa-solid fa-clock-rotate-left"></i>

        </div>

    </div>

    <!-- TABLE -->
    <div
        class="table-container"
        id="usersTable"
    >

        <div class="table-header">

            <h3>User Management</h3>

        </div>

        <table>

            <thead>

                <tr>

                    <th>USERNAME</th>

                    <th>EMAIL</th>

                    <th>ROLE</th>

                    <th>ORDERS</th>

                    <th>ACTIONS</th>

                </tr>

            </thead>

            <tbody>

                @foreach ($users->where('role_id', 1) as $user)

                <tr>

                    <td>{{ $user->username }}</td>

                    <td>{{ $user->email }}</td>

                    <td>

                        @if($user->role_id == 1)

                            <span class="badge badge-user">
                                User
                            </span>

                        @elseif($user->role_id == 2)

                            <span class="badge badge-admin">
                                Admin
                            </span>

                        @elseif($user->role_id == 3)

                            <span class="badge badge-super">
                                Super Admin
                            </span>

                        @endif

                    </td>

                    <td>{{ $user->orders_count }}</td>

                    <td>

                        <div class="actions">

                            <!-- EDIT ONLY -->
                            <button
                                class="btn btn-edit"
                                onclick="openModal(
                                    '{{ $user->id }}',
                                    '{{ $user->username }}',
                                    '{{ $user->email }}'
                                )">

                                Edit

                            </button>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

        <div
            class="table-container"
            id="ordersTable"
            style="display:none; margin-top:30px;"
        >

            <div class="table-header">

                <h3>Orders Management</h3>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>USER</th>

                        <th>PRODUCT</th>

                        <th>PRICE</th>

                        <th>STATUS</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($orders as $order)

                    <tr>

                        <td>{{ $order->id }}</td>

                        <td>{{ $order->user->username ?? '-' }}</td>

                        <td>
                            {{ $order->game_name }}
                            -
                            {{ $order->diamond }}
                        </td>

                        <td>{{ $order->total }}</td>

                        <td>{{ $order->status }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
        <div
            class="table-container"
            id="activityTable"
            style="display:none; margin-top:30px;"
        >

            <div class="table-header">

                <h3>Activity Logs</h3>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>USERNAME</th>

                        <th>ROLE</th>

                        <th>ACTIVITY</th>

                        <th>TIME</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($logs as $log)

                    <tr>

                        <td>{{ $log->username }}</td>

                        <td>{{ $log->role }}</td>

                        <td>{{ $log->activity }}</td>

                        <td>{{ $log->created_at }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- MODAL -->
<div class="modal" id="roleModal">

    <div class="modal-content">

        <span class="close" onclick="closeModal()">
            &times;
        </span>

        <h2>Edit User </h2>

        <form
            method="POST"
            action="/admin/update-user">

            @csrf

            <input
                type="hidden"
                name="user_id"
                id="user_id">

            <div class="form-group">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    id="username">

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    id="email">

            </div>

            <button
                type="submit"
                class="btn-save">

                Save Changes

            </button>

        </form>

    </div>

</div>

<script>

    function openModal(id, username, email)
    {
        document.getElementById('roleModal').style.display = 'flex';

        document.getElementById('user_id').value = id;

        document.getElementById('username').value = username;

        document.getElementById('email').value = email;
    }

    function closeModal()
    {
        document.getElementById('roleModal').style.display = 'none';
    }

    window.onclick = function(event)
    {
        let modal = document.getElementById('roleModal');

        if(event.target == modal)
        {
            modal.style.display = "none";
        }
    }

    function showTable(type){

        let usersTable =
        document.getElementById('usersTable');

        let ordersTable =
        document.getElementById('ordersTable');

        let activityTable =
        document.getElementById('activityTable');

        if(type === 'users'){

            usersTable.style.display = 'block';

            ordersTable.style.display = 'none';

            activityTable.style.display = 'none';

        }else if(type === 'orders'){

            usersTable.style.display = 'none';

            ordersTable.style.display = 'block';

            activityTable.style.display = 'none';

        }else{

            usersTable.style.display = 'none';

            ordersTable.style.display = 'none';

            activityTable.style.display = 'block';

        }

    }

</script>

<script>

    let logoutTimer;

    function resetTimer()
    {
        clearTimeout(logoutTimer);

        logoutTimer = setTimeout(function()
        {
            alert('Session berakhir karena tidak ada aktivitas selama 5 menit.');

            window.location.href = "/logout";

        }, 300000); // 300000 ms = 5 menit
    }

    // Aktivitas yang dianggap aktif
    window.onload = resetTimer;
    document.onmousemove = resetTimer;
    document.onkeypress = resetTimer;
    document.onclick = resetTimer;
    document.onscroll = resetTimer;

</script>

</body>
</html>