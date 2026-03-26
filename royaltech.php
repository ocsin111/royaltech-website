<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RoyalTech Metal Manufacturing Co.</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-firestore-compat.js"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2937">
</head>

<body class="bg-gray-100 text-gray-800">

  <!-- Header -->
  <header class="bg-gray-900 text-white p-5 sticky top-0 z-50">
  <img src="logo.png" alt="Trulli" width="100" height="100">
  <div class="max-w-7xl mx-auto flex justify-between items-center">
    <div class="flex items-center gap-3">
      <h1 class="text-xl font-bold">Royaltech Metal Manufacturing Co.</h1>
    </div>
    <nav class="hidden md:flex space-x-4">
      <a href="#home" class="hover:text-yellow-400 transition">Home</a>
      <a href="#about" class="hover:text-yellow-400 transition">About</a>
      <a href="#services" class="hover:text-yellow-400 transition">Services</a>
      <a href="#projects" class="hover:text-yellow-400 transition">Projects</a>
      <a href="#contact" class="hover:text-yellow-400 transition">Contact</a>
    </nav>
    <!-- Mobile Hamburger -->
    <div class="md:hidden">
      <button id="menuBtn" class="focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden flex-col gap-4 mt-4 md:hidden text-center">
    <a href="#home" class="hover:text-yellow-400 transition">Home</a>
    <a href="#about" class="hover:text-yellow-400 transition">About</a>
    <a href="#services" class="hover:text-yellow-400 transition">Services</a>
    <a href="#projects" class="hover:text-yellow-400 transition">Projects</a>
    <a href="#contact" class="hover:text-yellow-400 transition">Contact</a>
  </div>
</header>

<script>
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
menuBtn.addEventListener('click', () => {
  mobileMenu.classList.toggle('hidden');
});
</script>
  
  

  <!-- Hero -->
  <section id="home" class="bg-gray-800 text-white py-20 text-center" data-aos="fade-up">
  <h2 class="text-3xl md:text-5xl font-bold mb-4"> <p style="color:red;">ROYALTECH METAL MANUFACTURING CO.</p></h2>
  <p class="text-sm md:text-lg mb-6">Door 5 DEPC BLDG KM 13 PANACAN DAVAO CITY</p>
									
									<p><a href="https://www.facebook.com/RoyaltechRoofingSteelCompany">Visit Royaltech facebook page! click me!!</a></p>
</section>

  <!-- About -->
  <section id="about" class="py-16 max-w-6xl mx-auto px-4" data-aos="fade-right">
    <h2 class="text-3xl font-bold mb-6">About Us</h2>
    <p>
      RoyalTech Metal Manufacturing Co. delivers high-quality roofing and fabrication services across the Mindanao only.
    </p>
  </section>

  <!-- Services -->
  <section id="services" class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
      <h2 class="text-3xl font-bold mb-10">Our Services</h2>
      <div class="grid md:grid-cols-3 gap-6">
        <div data-aos="zoom-in" class="bg-gray-100 p-6 rounded-2xl">
          <h3 class="font-semibold">Colored Roofing</h3>
        </div>
        <div data-aos="zoom-in" class="bg-gray-100 p-6 rounded-2xl">
          <h3 class="font-semibold">Trusses Fabrication</h3>
        </div>
        <div data-aos="zoom-in" class="bg-gray-100 p-6 rounded-2xl">
          <h3 class="font-semibold">Spandrel</h3>
        </div>
		<div data-aos="zoom-in" class="bg-gray-100 p-6 rounded-2xl">
          <h3 class="font-semibold">Pvc panel</h3>
        </div>
		<div data-aos="zoom-in" class="bg-gray-100 p-6 rounded-2xl">
          <h3 class="font-semibold">Concrete Rooftile</h3>
      </div>
	  <div data-aos="zoom-in" class="bg-gray-100 p-6 rounded-2xl">
          <h3 class="font-semibold">Stone Coated Longspan</h3>
    </div>
  </section>

  <!-- Gallery -->
  <section id="projects" class="py-16 max-w-6xl mx-auto px-4">
    <h2 class="text-3xl font-bold mb-10 text-center">Finished Projects</h2>
    <div class="grid md:grid-cols-3 gap-6">
      <img src="7.jpg" class="rounded-xl" data-aos="fade-up" />
		<img src="red.jpg" class="rounded-xl" data-aos="fade-up" />
			<img src="concrete.jpg" class="rounded-xl" data-aos="fade-up" />
				<img src="orange.jpg" class="rounded-xl" data-aos="fade-up" />
					<img src="stone-rib.jpg" class="rounded-xl" data-aos="fade-up" />
						<img src="brown.jpg" class="rounded-xl" data-aos="fade-up" />
							<img src="2.jpg" class="rounded-xl" data-aos="fade-up" />
								<img src="1.jpg" class="rounded-xl" data-aos="fade-up" />
								<img src="5.jpg" class="rounded-xl" data-aos="fade-up" />
							<img src="pastor.jpg" class="rounded-xl" data-aos="fade-up" />
						<img src="singles.jpg" class="rounded-xl" data-aos="fade-up" />
					<img src="13.jpg" class="rounded-xl" data-aos="fade-up" />
				<img src="14.jpg" class="rounded-xl" data-aos="fade-up" />
			<img src="eu.jpg" class="rounded-xl" data-aos="fade-up" />
	  <img src="nice.jpg" class="rounded-xl" data-aos="fade-up" />

    </div>
  </section>

  <!-- Quote Form -->
  <div class="max-w-4xl mx-auto px-4">
    <h2 class="text-3xl font-bold mb-6 text-center">Request Quote</h2>

    <form onsubmit="saveData(event)" class="grid gap-4">
      <input id="name" type="text" placeholder="Full Name" class="p-3 rounded border" required>
      <input id="location" type="text" placeholder="Location" class="p-3 rounded border" required>
      <input id="phone" type="text" placeholder="Phone" class="p-3 rounded border" required>
      <input id="roof" type="number" placeholder="Roof Size" class="p-3 rounded border" required>

      <button class="bg-green-600 text-white py-3 rounded">Click Submit</button>
    </form>
  </div>
</section>


<script>
document.addEventListener("DOMContentLoaded", () => {
  // Save request
  const form = document.querySelector("form");
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const data = {
      name: form.name.value,
      location: form.location.value,
      phone: form.phone.value,
      roof: form.roof.value,
      timestamp: new Date().toLocaleString()
    };

    let requests = JSON.parse(localStorage.getItem("requests")) || [];
    requests.push(data);
    localStorage.setItem("requests", JSON.stringify(requests));

    alert("Request submitted successfully!");
    form.reset();
    loadAdminData();
  });

  // Load admin requests
  function loadAdminData() {
    const container = document.getElementById("adminData");
    if (!container) return;

    const requests = JSON.parse(localStorage.getItem("requests")) || [];
    container.innerHTML = requests.map((r, index) => `
      <div class="bg-white p-4 rounded shadow mb-2">
        <p><strong>#${index + 1}</strong> | ${r.timestamp}</p>
        <p><strong>Name:</strong> ${r.name}</p>
        <p><strong>Location:</strong> ${r.location}</p>
        <p><strong>Phone:</strong> ${r.phone}</p>
        <p><strong>Roof Size:</strong> ${r.roof} meters</p>
      </div>
    `).join("");
  }

  loadAdminData();
  self.addEventListener('install', event => {
  console.log('Service Worker installed');
});

self.addEventListener('fetch', event => {
  // Can cache requests here for offline usage
});
});
const CACHE_NAME = 'royaltech-cache-v1';
const urlsToCache = [
  './',
  './index.html',
  './manifest.json',
  './logo.png',
  'https://cdn.tailwindcss.com'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', (event) => {
  event.respondWith(
    caches.match(event.request)
      .then((response) => response || fetch(event.request))
  );
});
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('sw.js')
    .then(() => console.log('Service Worker registered'));
}
const firebaseConfig = {
  apiKey: "YOUR_API_KEY",
  authDomain: "YOUR_PROJECT.firebaseapp.com",
  projectId: "YOUR_PROJECT_ID",
  storageBucket: "YOUR_PROJECT.appspot.com",
  messagingSenderId: "SENDER_ID",
  appId: "APP_ID"
};
firebase.initializeApp(firebaseConfig);
const db = firebase.firestore();
const saveRequestFirebase = async (data) => {
  try {
    await db.collection('quoteRequests').add(data);
    alert('Request submitted to cloud!');
  } catch(err) {
    alert('Error saving request: ' + err);
  }
};
if (navigator.onLine) {
  saveRequestFirebase(data);
} else {
  saveRequestLocal(data);
}
</script>
		
      </form>
    </div>
  </section>
 
  <!-- Messenger Chat -->
  <div id="home"></div>
  <div id="fb-customer-chat" class="fb-customerchat"
    attribution="biz_inbox"
    page_id="https://www.facebook.com/RoyaltechRoofingSteelCompany">
  </div>

  <script>
    AOS.init();

    window.fbAsyncInit = function() {
      FB.init({
        xfbml: true,
        version: 'v18.0'
      });
    };

    (function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = 'emailjs.send("service_","template_xyz456",{';
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
  </script>
  
<!-- Map -->
  <section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4">
      <h2 class="text-3xl font-bold mb-6 text-center">Our Location</h2>
      <div class="w-full h-[400px] rounded-2xl overflow-hidden shadow">
        <iframe
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1652.09158577595!2d125.65501369947722!3d7.145170863919437!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32f96d4fa1a418db%3A0x162d3f406fcd086d!2sROYALTECH%20METAL%20MANUFACTURING%20CO%20(NEW%20MAIN%20OFFFICE)!5e1!3m2!1sen!2sph!4v1774241520486!5m2!1sen!2sph" 
		  width="1500" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </iframe>
      </div>
    </div>
  </section>
   <!-- Contact -->
  <section id="contact" class="bg-gray-900 text-white py-16 text-center">
    <h2 class="text-3xl font-bold mb-4">Contact Us</h2>
    <p>Email: royaltechmetal@gmail.com</p>
    <p>Tel#: 082-282-0090</p>
  </section>
  <style>
.scroll-left {
 height: 50px;	
 overflow: hidden;
 position: relative;
 background: green;
 color: black;
 border: 1px solid red;
}
.scroll-left p {
 position: absolute;
 width: 100%;
 height: 100%;
 margin: 0;
 line-height: 50px;
 text-align: center;
 /* Starting position */
 transform:translateX(100%);
 /* Apply animation to this element */
 animation: scroll-left 10s linear infinite;
}
/* Move it (define the animation) */
@keyframes scroll-left {
 0%   {
 transform: translateX(100%); 		
 }
 100% {
 transform: translateX(-100%); 
 }
}
</style>

<div class="scroll-left">
<p>WELCOME! TO ROYALTECH METAL MANUFACTURING CO. </p>
</div>
  <p>created by: Dodongpurakan</p>

</body>
</html>