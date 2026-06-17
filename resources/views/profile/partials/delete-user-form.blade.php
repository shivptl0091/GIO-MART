<section class="delete-section">

<style>
.delete-section{
    max-width:750px;
    margin:30px auto;
    font-family: Arial, sans-serif;
    background:#f6f7fb;
    padding:20px;
}

.card{
    background:#fff;
    border-radius:14px;
    padding:22px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.title{
    font-size:18px;
    font-weight:700;
    color:#1a1a2e;
}

.sub{
    font-size:13px;
    color:#777;
    margin-top:6px;
}

.btn-danger{
    margin-top:15px;
    background:#e53e3e;
    color:#fff;
    border:none;
    padding:10px 16px;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
}

.btn-danger:hover{
    opacity:0.9;
}

/* MODAL */
.modal-overlay{
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.modal{
    background:#fff;
    width:400px;
    border-radius:12px;
    padding:20px;
}

.modal h3{
    font-size:16px;
    margin-bottom:10px;
    color:#1a1a2e;
}

input{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-top:10px;
}

.actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:15px;
}

.btn-cancel{
    background:#eee;
    border:none;
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
}

.btn-delete{
    background:#e53e3e;
    color:#fff;
    border:none;
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
}
</style>

<div class="card">

    <div class="title">Delete Account</div>
    <div class="sub">
        Once deleted, all your data will be permanently removed.
    </div>

    <button class="btn-danger" onclick="openModal()">
        Delete Account
    </button>

</div>

<!-- MODAL -->
<div class="modal-overlay" id="modal">
    <div class="modal">

        <h3>Are you sure?</h3>
        <p style="font-size:13px;color:#777;">
            Enter password to confirm account deletion.
        </p>

        <input type="password" placeholder="Enter password">

        <div class="actions">
            <button class="btn-cancel" onclick="closeModal()">Cancel</button>
            <button class="btn-delete">Delete</button>
        </div>

    </div>
</div>

<script>
function openModal(){
    document.getElementById('modal').style.display = 'flex';
}
function closeModal(){
    document.getElementById('modal').style.display = 'none';
}
</script>

</section>