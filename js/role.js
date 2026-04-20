const currentUser = JSON.parse(localStorage.getItem("currentUser"));

// redirect if not logged in
if (!currentUser) {
  window.location.href = "login.html";
}

// protect admin page
if (window.location.pathname.includes("admin.html")) {
  if (currentUser.role !== "admin") {
    alert("Access denied!");
    window.location.href = "dashboard.html";
  }
}