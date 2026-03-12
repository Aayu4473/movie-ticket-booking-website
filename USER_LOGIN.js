document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
  
    const inputs = document.querySelectorAll('#loginForm input');
    const name = inputs[0].value.trim();
    const contact = inputs[1].value.trim();
    const email = inputs[2].value.trim();
    const password = inputs[3].value.trim();
  
    const errorMsg = document.getElementById('errorMsg');
    const welcomeMsg = document.getElementById('welcomeMsg');
  
    if (name && contact && email && password) {
      errorMsg.textContent = '';
      welcomeMsg.textContent = `Welcome, ${name}! Redirecting...`;
      welcomeMsg.style.display = 'block';
  
      
      setTimeout(() => {
        window.location.href = 'event_page.html';
      }, 1500);
    } else {
      errorMsg.textContent = 'Please fill out all fields correctly.';
      welcomeMsg.style.display = 'none';
    }
  });
  
  