  </main>
  <footer class="border-top py-3 text-center text-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const html = document.documentElement;
    const bouton = document.getElementById("btn-theme");
    html.setAttribute("data-bs-theme", localStorage.getItem("theme") || "light");
    bouton.addEventListener("click", () => {
      const nouveau = html.getAttribute("data-bs-theme") === "dark" ? "light" : "dark";
      html.setAttribute("data-bs-theme", nouveau);
      localStorage.setItem("theme", nouveau);
    });
  </script>
</body>
</html>