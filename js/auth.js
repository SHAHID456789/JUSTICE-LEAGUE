// REGISTER
document.getElementById("registerForm")?.addEventListener("submit", function(e) {
  e.preventDefault();

  const user = {
    name: document.getElementById("name").value,
    email: document.getElementById("email").value,
    password: document.getElementById("password").value,
    role: document.getElementById("role").value
  };

  let users = JSON.parse(localStorage.getItem("users")) || [];

  // check duplicate
  if (users.some(u => u.email === user.email)) {
    alert("User already exists!");
    return;
  }

  users.push(user);
  localStorage.setItem("users", JSON.stringify(users));

  alert("Registered successfully!");
  window.location.href = "login.html";
});


// LOGIN
document.getElementById("loginForm")?.addEventListener("submit", function(e) {
  e.preventDefault();

  const email = document.getElementById("loginEmail").value;
  const password = document.getElementById("loginPassword").value;
  const role = document.getElementById("loginRole").value;

  let users = JSON.parse(localStorage.getItem("users")) || [];

  const validUser = users.find(
    u => u.email === email && u.password === password && u.role === role
  );

  if (validUser) {
    localStorage.setItem("currentUser", JSON.stringify(validUser));

    if (role === "admin") {
      window.location.href = "admin.html";
    } else {
      window.location.href = "dashboard.html";
    }
  } else {
    alert("Invalid credentials!");
  }
});