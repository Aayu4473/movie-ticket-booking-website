
document.getElementById('adminLoginForm').addEventListener('submit', function (e) {
    e.preventDefault();
  
   
    const email = document.getElementById('admin_ID').value.trim();
    const password = document.getElementById('password').value.trim();
  
    // Dummy login check (Replace with PHP/SQL-based backend)
    if ((name === "MUSKAN BHADALA" && email === "BHADALAMUSKAN@GMAIL.COM" && password === "12345") ||
        (name === "VISHAKHA" && email === "VERMAVISHAKHA@GMAIL.COM" && password === "12345")) {
      window.location.href = "admin_dashboard.html"; // Link to admin dashboard
    } else {
      document.getElementById("errorMsg").innerText = "Invalid login credentials. Please try again.";
    }
  });
  
