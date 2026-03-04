// Simple SPA-like helpers for filtering & small interactions
(function(){
  const qs = (s, el=document) => el.querySelector(s);
  const qsa = (s, el=document) => Array.from(el.querySelectorAll(s));

  // Active menu highlight based on body data-page
  const page = document.body.getAttribute("data-page");
  qsa(".menu a").forEach(a=>{
    if(a.getAttribute("data-page") === page) a.classList.add("active");
  });

  // Destinations filtering
  const search = qs("#search");
  const category = qs("#category");
  const rows = qsa("[data-destination-row]");
  function applyFilter(){
    const q = (search?.value || "").trim().toLowerCase();
    const c = (category?.value || "all");
    rows.forEach(r=>{
      const name = r.getAttribute("data-name")?.toLowerCase() || "";
      const cat = r.getAttribute("data-category") || "";
      const okQ = !q || name.includes(q);
      const okC = c === "all" || cat === c;
      r.style.display = (okQ && okC) ? "" : "none";
    });
  }
  if(search) search.addEventListener("input", applyFilter);
  if(category) category.addEventListener("change", applyFilter);

  // Copy hotline button
  const copyBtn = qs("[data-copy-hotline]");
  if(copyBtn){
    copyBtn.addEventListener("click", async ()=>{
      const text = copyBtn.getAttribute("data-copy-hotline");
      try{
        await navigator.clipboard.writeText(text);
        copyBtn.textContent = "Copied ✓";
        setTimeout(()=> copyBtn.textContent = "Copy hotline", 1200);
      }catch(e){
        alert("Copy failed. Hotline: " + text);
      }
    });
  }

  // Contact form demo (no backend)
  const form = qs("#contactForm");
  if(form){
    form.addEventListener("submit", (e)=>{
      e.preventDefault();
      const fd = new FormData(form);
      const payload = Object.fromEntries(fd.entries());
      const out = qs("#formOutput");
      out.textContent = "Thanks! Your message has been recorded locally (demo):\n\n" + JSON.stringify(payload, null, 2);
      out.style.display = "block";
      form.reset();
    });
  }
})();
