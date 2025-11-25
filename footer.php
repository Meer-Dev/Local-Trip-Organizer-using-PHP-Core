 <style>
      .site-footer {
        background-color: #111827;
        color: #d1d5db;
      }
      .site-footer a {
        color: #d1d5db;
        text-decoration: none;
      }
      .site-footer a:hover {
        color: #fff;
      }
</style>

   <footer class="site-footer text-center py-3 mt-5">
      <div class="container">
        <p class="mb-0">&copy; <span id="year"></span> Local Tour Planner All rights reserved.</p>
      </div>
    </footer>

    <script>
      document.getElementById('year').textContent = new Date().getFullYear();
    </script>