
@include('master.header')
@section('title','My Profile')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
    .profile-page{
    background:#f5f5f7;
    padding:30px 0;
    font-family:'Inter',sans-serif;
}

.profile-container{
    width:90%;
    max-width:1400px;
    margin:30px auto;
    display:flex;
    gap:25px;
}

/* LEFT */

.profile-sidebar{
    width:350px;
}

.profile-card{
    background:#eef8ff;
    border-radius:16px;
    padding:30px;
    text-align:center;
}

.profile-avatar{
    width:120px;
    height:120px;
    background:#e5e7eb;
    border-radius:50%;
    margin:auto;
    position:relative;
}

.profile-avatar i{
    font-size:55px;
    color:#666;
    line-height:120px;
}

.edit-icon{
    position:absolute;
    bottom:5px;
    right:5px;
    width:30px;
    height:30px;
    border-radius:50%;
    background:#0d6efd;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
}

.profile-name{
    margin-top:18px;
    font-size:24px;
    font-weight:700;
}

.sidebar-menu{
    margin-top:20px;
    background:#fff;
    border-radius:16px;
    padding:12px;
}

.sidebar-item{
    display:flex;
    align-items:center;
    gap:15px;
    text-decoration:none;
    color:#333;
    padding:16px;
    border-radius:12px;
    margin-bottom:8px;
    font-size:17px;
    font-weight:600;
    transition:.3s;
}

.sidebar-item:hover{
    background:#eef8ff;
}

.sidebar-item.active{
    background:#eef8ff;
}

.sidebar-item i{
    width:20px;
}

/* RIGHT */

.profile-content{
    flex:1;
}

.page-title{
    font-size:42px;
    font-weight:800;
    margin-bottom:25px;
}

.card-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.profile-box{
    background:#fff;
    border-radius:18px;
    padding:30px;
    min-height:180px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
    transition:.3s;
    cursor:pointer;
}

.profile-box:hover{
    transform:translateY(-5px);
    box-shadow:0 8px 20px rgba(0,0,0,.12);
}

.profile-box i{
    font-size:32px;
    color:#008ecc;
}

.profile-box h3{
    font-size:26px;
    margin-top:20px;
}

.profile-box p{
    color:#666;
    margin-top:8px;
}

/* RESPONSIVE */

@media(max-width:991px){

.profile-container{
    flex-direction:column;
}

.profile-sidebar{
    width:100%;
}

.card-grid{
    grid-template-columns:1fr;
}

.page-title{
    font-size:30px;
}


}

</style>

<div class="profile-container">

    <!-- LEFT -->

    <div class="profile-sidebar">

        <div class="profile-card">

            <div class="profile-avatar">

                <i class="fa-solid fa-user"></i>

                <div class="edit-icon">

                    <i class="fa-solid fa-pen"></i>

                </div>

            </div>

            <div class="profile-name">

                {{ Auth::check() ? Auth::user()->name : 'Guest User' }}

            </div>

        </div>


        <div class="sidebar-menu">

            <a href="#" class="sidebar-item active">

                <i class="fa-solid fa-user"></i>

                My Profile

            </a>

            <a href="#" class="sidebar-item">

                <i class="fa-solid fa-bookmark"></i>

                My List

            </a>

            <a href="#" class="sidebar-item">

                <i class="fa-solid fa-location-dot"></i>

                Delivery Address

            </a>

            <a href="#" class="sidebar-item">

                <i class="fa-solid fa-wallet"></i>

                Wallet

            </a>

            <a href="#" class="sidebar-item">

                <i class="fa-solid fa-id-card"></i>

                PAN Information

            </a>

        </div>

    </div>


    <!-- RIGHT -->

    <div class="profile-content">

        <div class="page-title">

            My Profile

        </div>

      <div class="card-grid">

    <a href="{{ route('my.orders') }}" class="profile-link">
        <div class="profile-box">
            <i class="fa-solid fa-box"></i>
            <h3>Orders</h3>
            <p>Track, returns and buy again</p>
        </div>
    </a>

    <div class="profile-box">
        <i class="fa-solid fa-heart"></i>
        <h3>Wishlist</h3>
        <p>Order or edit from list</p>
    </div>

    <div class="profile-box">
        <i class="fa-solid fa-percent"></i>
        <h3>Coupons</h3>
        <p>Offers and discounts</p>
    </div>

    <div class="profile-box">
        <i class="fa-solid fa-user-gear"></i>
        <h3>Personal Info</h3>
        <p>Edit your profile</p>
    </div>

    <div class="profile-box">
        <i class="fa-solid fa-circle-question"></i>
        <h3>Help</h3>
        <p>Contact support</p>
    </div>

</div>
