<section class="pwd-section">

<style>
.pwd-section{
    max-width:750px;
    margin:30px auto;
    font-family: Arial, sans-serif;
    background:#f6f7fb;
    padding:20px;
}

.pwd-card{
    background:#fff;
    border-radius:14px;
    padding:22px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.pwd-title{
    font-size:18px;
    font-weight:700;
    color:#1a1a2e;
}

.pwd-sub{
    font-size:13px;
    color:#777;
    margin-bottom:15px;
}

.group{
    margin-bottom:15px;
}

label{
    display:block;
    font-size:13px;
    font-weight:600;
    margin-bottom:6px;
    color:#444;
}

input{
    width:100%;
    padding:10px 12px;
    border:1px solid #e5e5e5;
    border-radius:10px;
    font-size:14px;
    outline:none;
}

input:focus{
    border-color:#378ADD;
    box-shadow:0 0 0 3px rgba(55,138,221,0.12);
}

.btn{
    background:linear-gradient(135deg,#378ADD,#1c4fa0);
    color:#fff;
    border:none;
    padding:10px 16px;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
}

.btn:hover{
    transform:translateY(-2px);
}

.success{
    margin-top:10px;
    font-size:13px;
    color:#16a34a;
}

.error{
    font-size:12px;
    color:#e53e3e;
    margin-top:4px;
}
</style>

<div class="pwd-card">

    <div class="pwd-title">Update Password</div>
    <div class="pwd-sub">Ensure your account is using a strong password</div>

    <form>

        <div class="group">
            <label>Current Password</label>
            <input type="password" placeholder="Enter current password">
        </div>

        <div class="group">
            <label>New Password</label>
            <input type="password" placeholder="Enter new password">
        </div>

        <div class="group">
            <label>Confirm Password</label>
            <input type="password" placeholder="Confirm password">
        </div>

        <button type="button" class="btn">
            Save Password
        </button>

        <!-- success message -->
        <!-- <div class="success">✔ Password updated successfully</div> -->

    </form>

</div>

</section>