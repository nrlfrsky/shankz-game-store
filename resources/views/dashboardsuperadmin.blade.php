<!-- resources/views/dashboardsuperadmin.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>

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

        /* ALERT */

        .alert{
            padding:15px 20px;
            border-radius:12px;
            margin-bottom:25px;
            font-weight:500;
        }

        .alert-success{
            background:#d4edda;
            color:#155724;
        }

        .alert-error{
            background:#f8d7da;
            color:#721c24;
        }

        /* CARDS */

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
            margin-bottom:40px;
        }

        .card-link{
            text-decoration:none;
        }

        .card{
            position:relative;
            overflow:hidden;
            border-radius:20px;
            padding:30px;
            color:white;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
            transition:.3s;
            cursor:pointer;
        }

        .card:hover{
            transform:translateY(-5px);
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

        .purple{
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

        /* TABLE */

        .table-container{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .table-header{
            padding:25px 30px;
            border-bottom:1px solid #eee;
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

        tbody tr:hover{
            background:#f8f5ff;
        }

        /* BADGE */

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

        /* BUTTON */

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
            transition:0.3s;
            color:white;
        }

        .btn-edit{
            background:#43a047;
        }

        .btn-edit:hover{
            background:#2e7d32;
        }

        .btn-delete{
            background:#e53935;
        }

        .btn-delete:hover{
            background:#c62828;
        }

        .logout-btn{
            background:#5e35b1;
            color:white;
            padding:12px 20px;
            border-radius:12px;
            text-decoration:none;
            font-weight:600;
            position:fixed;
            top:20px;
            right:20px;
        }

        /* MODAL */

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

        .form-group input,
        .form-group select{
            width:100%;
            padding:14px;
            border-radius:10px;
            border:1px solid #ddd;
            outline:none;
            font-size:15px;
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

        @media(max-width:768px){

            .container{
                padding:20px;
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

<a href="/logout" class="logout-btn">

    Logout

</a>

<div class="container">

    <!-- ALERT -->
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-error">
            {{ session('error') }}
        </div>

    @endif

    <!-- TITLE -->
    <div class="dashboard-title">

        <h1>Dashboard</h1>

        <p>
            Manage users, roles and permissions
        </p>

    </div>

    <!-- CARDS -->
    <div class="cards">

        <!-- USERS -->
        <a href="/superadmin/dashboard?show=users"
           class="card-link">

            <div class="card green">

                <h2>{{ $totalUsers }}</h2>

                <p>Total Users</p>

                <i class="fa-solid fa-users"></i>

            </div>

        </a>

        <!-- ORDERS -->
        <a href="/superadmin/dashboard?show=orders"
           class="card-link">

            <div class="card orange">

                <h2>{{ $totalOrders }}</h2>

                <p>Total Orders</p>

                <i class="fa-solid fa-cart-shopping"></i>

            </div>

        </a>

        <!-- ACTIVITY -->
        <a href="/superadmin/dashboard?show=activity"
        class="card-link">

            <div class="card purple">

                <h2>{{ $totalLogs }}</h2>

                <p>Activity Logs</p>

                <i class="fa-solid fa-clock-rotate-left"></i>

            </div>

        </a>

        <!-- RECYCLE BIN -->
        <a href="/superadmin/dashboard?show=recyclebin"
        class="card-link">

            <div class="card orange">

                <h2>
                    {{ \App\Models\User::onlyTrashed()->count() }}
                </h2>

                <p>Pembuangan Sementara</p>

                <i class="fa-solid fa-trash-can"></i>

            </div>

        </a>

    </div>

    <!-- TABLE -->
    <div class="table-container">
        <div class="table-header">
            @if($show == 'orders')
                <h3>Orders Management</h3>
            @elseif($show == 'activity')
                <h3>Activity Logs</h3>
            @elseif($show == 'recyclebin')
                <h3>Pembuangan Sementara</h3>
            @else
                <h3>User Management</h3>
            @endif
        </div>

        <table>
            @if($show == 'orders')
            <!-- ORDERS TABLE -->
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
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->username ?? '-' }}</td>
                    <td>
                        {{ $order->game_name }}
                        -
                        {{ $order->diamond }}
                    </td>
                    <td>
                        {{ $order->total }}
                    </td>
                    <td>{{ $order->status ?? 'Pending' }}</td>
                </tr>
                @endforeach
            </tbody>

            @elseif($show == 'activity')
            <thead>
                <tr>
                    <th>USERNAME</th>
                    <th>ROLE</th>
                    <th>ACTION TYPE</th>
                    <th>ACTIVITY</th>
                    <th>OLD VALUE</th>
                    <th>NEW VALUE</th>
                    <th>IP ADDRESS</th>
                    <th>TIME</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td>{{ $log->username }}</td>
                    <td>{{ $log->role }}</td>
                    <td>{{ $log->action_type ?? '-' }}</td>
                    <td>{{ $log->activity }}</td>
                    <td>
                        @if($log->old_value)
                            <pre style="font-size:12px">{{ json_encode($log->old_value, JSON_PRETTY_PRINT) }}
                            </pre>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($log->new_value)
                            <pre style="font-size:12px">{{ json_encode($log->new_value, JSON_PRETTY_PRINT) }}
                            </pre>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $log->ip_address }}</td>
                    <td>
                        {{ $log->created_at->format('d-m-Y H:i:s') }}
                    </td>
                </tr>
                @endforeach
            </tbody>

            @elseif($show == 'recyclebin')
            <thead>

                <tr>

                    <th>USERNAME</th>

                    <th>EMAIL</th>

                    <th>ROLE</th>

                    <th>DELETED AT</th>

                    <th>ACTIONS</th>

                </tr>

            </thead>

            <tbody>

                @foreach($deletedUsers as $user)

                <tr>

                    <td>{{ $user->username }}</td>

                    <td>{{ $user->email }}</td>

                    <td>

                        @if($user->role_id == 1)

                            User

                        @elseif($user->role_id == 2)

                            Admin

                        @elseif($user->role_id == 3)

                            Super Admin

                        @endif

                    </td>

                    <td>

                        {{ $user->deleted_at }}

                    </td>

                    <td>

                        <div class="actions">

                            {{-- PULIHKAN --}}
                            <form
                                action="{{ route('superadmin.users.restore',$user->id) }}"
                                method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-edit">

                                    Pulihkan

                                </button>

                            </form>

                            {{-- HAPUS PERMANEN --}}
                            <form
                                action="{{ route('superadmin.users.forceDelete',$user->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-delete"
                                    onclick="return confirm('Hapus permanen user ini?')">

                                    Hapus Permanen

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

            @else

            <!-- USERS TABLE -->
            <thead>

                <tr>
                    <th>USERNAME</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th>ACTIONS</th>
                </tr>

            </thead>

            <tbody>

                @foreach($users as $user)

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

                    <td>

                        <div class="actions">

                            <button
                                class="btn btn-edit"
                                onclick="openModal(
                                    '{{ $user->id }}',
                                    '{{ $user->username }}',
                                    '{{ $user->email }}',
                                    '{{ $user->role_id }}'
                                )">

                                Edit

                            </button>

                            @if(auth()->user()->role_id == 3)

                            <form
                                action="{{ route('superadmin.users.destroy', $user->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-delete"
                                    onclick="return confirm('Delete this user?')">

                                    Delete

                                </button>

                            </form>

                            @endif

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

            @endif

        </table>

    </div>

</div>

<!-- MODAL -->
<div class="modal" id="roleModal">

    <div class="modal-content">

        <span class="close" onclick="closeModal()">
            &times;
        </span>

        <h2>Edit User</h2>

        <form
            method="POST"
            action="/superadmin/change-role">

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
                    id="username"
                    required>

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    required>

            </div>

            <div class="form-group">

                <label>Select Role</label>

                <select name="role_id" id="role_id">

                    @foreach($roles as $role)

                        <option value="{{ $role->id }}">
                            {{ ucfirst($role->name) }}
                        </option>

                    @endforeach

                </select>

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

    function openModal(id, username, email, roleId)
    {
        document.getElementById('roleModal').style.display = 'flex';

        document.getElementById('user_id').value = id;

        document.getElementById('username').value = username;

        document.getElementById('email').value = email;

        document.getElementById('role_id').value = roleId;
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