@include('Admin.adminlayouts.admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .profile-container{
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            height: fit-content;
        }
        
        h3{
            text-align: center;
        }

        .profile-card{
            padding: 18px 30px;
        }
        
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 6px;
            padding: 18px 30px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: 0.2s ease;
            display: inline-flex;
            align-items: center;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: #fff;
            font-size: 16px;
            gap: 8px;
        }

        .actions button:hover{
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: #000;
        }

        .profile-avatar {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 18px;
            background: #f0f0f0;
            box-shadow: 0 2px 8px rgba(26,188,156,0.10);
        }

        .profile-title {
            font-size: 2rem;
            font-weight: 600;
            color: #222;
            margin-bottom: 8px;
        }

        .profile-info {
            font-size: 1.1rem;
            color: #444;
            margin-bottom: 18px;
        }

        .profile-label {
            color: #1abc9c;
            font-weight: 500;
            margin-right: 6px;
        }

        .profile-logout-btn {
            padding: 12px 36px;
            border-radius: 8px;
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: #fff;
            border: none;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            margin-top: 18px;
            transition: 0.5s;
        }

        .profile-logout-btn:hover {
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
            color: #000;
        }

        .profile-top {
            color: #ffffff;
            padding: 28px 253px;
        }

        .avatar {
            width: 90px;
            height: 90px;
            background: #ffffff;
            color: #000000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 600;
            flex-shrink: 0;
            border: 2px solid #000000;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h3>Admin Profile</h3>
        <div class="profile-top">
            @if(Auth::check() && Auth::user()->avatar)
            <div class="avatar">
                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" width="90" height="90" style="border-radius:50%;" alt="Avatar">
            </div>
            @else
            <div class="avatar">
                <i class="fas fa-user"></i>
            </div>
            @endif
        </div>
        <div class="profile-card">
            @if(Auth::check())
            <div class="profile-info">
                <span class="profile-label">Name:</span>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
            </div>
            <div class="profile-info">
                <span class="profile-label">Email:</span> {{ Auth::user()->email }}
            </div>
            <div class="profile-info">
                <span class="profile-label">Number:</span> {{ Auth::user()->phone }}
            </div>
        </div>
        <div class="actions">
            <a href="#"><button class="btn btn-edit">Edit Profile</button></a>
            <a href="#"><button class="btn btn-edit">Change Password</button></a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
        @else
        <div class="profile-title">You are not logged in.</div>
        @endif
    </div>
</body>
</html>