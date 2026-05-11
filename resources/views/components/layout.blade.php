@props([
    'transparent' => false
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     @vite('resources/css/app.css')
    <link rel="icon" type="image/png" href="/img/logo_UIJ.png" />
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <title>PMB UIJ</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body class="h-full scroll-smooth">
  <div class="bg-[#f6f7fb]">
    
      <header class="fixed inset-x-0 top-0 z-50">
        <x-navbar :transparent="$transparent ?? false"/>
      
    </header>

    <main class="mb-10">
          {{ $slot }}
    </main>


      <x-footer/>
  </div>
{{-- <script>
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 5) {
      navbar.classList.add('bg-white', 'shadow-md', 'py-2');
      navbar.classList.remove('bg-transparent', 'py-6');
    } else {
      navbar.classList.remove('bg-white', 'shadow-md', 'py-2');
      navbar.classList.add('bg-transparent', 'py-6');
    }
  });
</script> --}}


<script>
const nav = document.getElementById("navInner");
const menu = document.getElementById("navMenu");
const text = document.getElementById("navText");
const login = document.getElementById("navLogin");

const isSolid = nav.classList.contains("force-solid");

window.addEventListener("scroll", () => {

  if (isSolid) return;

  if (window.scrollY > 30) {

    nav.classList.add("bg-white/70","backdrop-blur-md","shadow-md","py-3");
    nav.classList.remove("bg-transparent","py-2");

    menu.classList.remove("text-white");
    menu.classList.add("text-gray-800");

    text.classList.remove("text-white");
    text.classList.add("text-gray-800");

    login.classList.remove("border-white","text-white");
    login.classList.add("bg-green-700","text-white","border-transparent");

  } else {

    nav.classList.add("bg-transparent","py-2");
    nav.classList.remove("bg-white/70","backdrop-blur-md","shadow-md","py-3");

    menu.classList.remove("text-gray-800");
    menu.classList.add("text-white");

    text.classList.remove("text-gray-800");
    text.classList.add("text-white");

    login.classList.remove("bg-green-700","text-white","border-transparent");
    login.classList.add("border-white","text-white");

  }

});
</script>


<script>
function openMenu() {
  document.getElementById("mobileMenu").classList.remove("-translate-x-full");
}

function closeMenu() {
  document.getElementById("mobileMenu").classList.add("-translate-x-full");
}

function toggleDropdown() {
  document.getElementById("dropdownMobile").classList.toggle("hidden");
}
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>
</body>
</html>