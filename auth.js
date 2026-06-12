import { 
    signInWithEmailAndPassword,
    onAuthStateChanged,
    signOut
} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";

import { auth } from "./firebase-config.js";


// LOGIN
window.loginAdmin = function () {

    const email = document.getElementById("loginEmail").value;
    const password = document.getElementById("loginPassword").value;

    signInWithEmailAndPassword(auth, email, password)
        .then((userCredential) => {

            showToast("Login berhasil!");

            closeLoginModal();

            switchPage('dashboard');

        })
        .catch((error) => {

            showToast("Email / Password salah", "error");
            console.error(error);

        });
};


// CEK STATUS LOGIN
onAuthStateChanged(auth, (user) => {

    if (user) {

        console.log("Admin login:", user.email);

    } else {

        console.log("Belum login");

    }

});


// LOGOUT
window.logoutAdmin = function () {

    signOut(auth)
        .then(() => {

            showToast("Logout berhasil");

            openLoginModal();

        });

};

// ==========================================
// INIT AFTER DOM LOADED
// ==========================================
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // FILTER & SEARCH INIT
    // ==========================================
    const searchInput = document.getElementById('smartSearch');

    const posisiFilter = document.getElementById('posisi');
    const pendidikanFilter = document.getElementById('pendidikan');
    const statusFilter = document.getElementById('status');

    if(searchInput){
        searchInput.addEventListener('keyup', applyFilters);
    }

    if(posisiFilter){
        posisiFilter.addEventListener('change', applyFilters);
    }

    if(pendidikanFilter){
        pendidikanFilter.addEventListener('change', applyFilters);
    }

    if(statusFilter){
        statusFilter.addEventListener('change', applyFilters);
    }

    // ==========================================
    // LOAD DEFAULT SECTION
    // ==========================================
    const dashBtn = document.querySelector('.nav-item');

    if(dashBtn){
        switchPage('dashboard', dashBtn);
    }

    // ==========================================
    // AUTO LOAD FORM
    // ==========================================
    addReferensi();
    addDataDiri();

    // ==========================================
    // RESET DATABASE CONFIRMATION
    // ==========================================
    const inputReset = document.getElementById('input-confirm-reset');
    const btnReset = document.getElementById('btn-reset-db');

    if(inputReset){

        inputReset.addEventListener('keyup', function(){

            if(this.value === 'RESET'){
                btnReset.disabled = false;
            } else {
                btnReset.disabled = true;
            }

        });

    }

    if(btnReset){

        btnReset.addEventListener('click', function(){

            if(confirm('Yakin hapus semua database?')){

                window.location.href = 'reset_database.php';

            }

        });

    }

    // ==========================================
    // SUBMIT SAFE
    // ==========================================
    document.querySelectorAll("form").forEach(form => {

        form.addEventListener("submit", function(){

            const btn = form.querySelector(
                'button[type="submit"]'
            );

            if(btn){

                btn.disabled = true;
                btn.innerHTML = "Menyimpan...";

            }

        });

    });

});