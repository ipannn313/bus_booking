// app.js
document.addEventListener('DOMContentLoaded', ()=> {
  // simple helper to fetch JSON
  window.fetchJSON = async (url, opts={}) => {
    const r = await fetch(url, opts);
    return await r.json();
  }
});
// Fetch tickets by route
fetch('/bus_booking/api/reports_bookings_by_route.php')
  .then(r=>r.json())
  .then(j=>{
    new Chart(document.getElementById('chartRoute'), {
      type: 'bar',
      data: { labels: j.labels, datasets: [{ label: 'Tickets booked', data: j.data, backgroundColor:'#667eea' }]},
      options: { responsive:true, maintainAspectRatio:false }
    });
  });

// Fetch tickets by day
fetch('/bus_booking/api/reports_bookings_by_day.php')
  .then(r=>r.json())
  .then(j=>{
    new Chart(document.getElementById('chartDay'), {
      type: 'line',
      data: { labels: j.labels, datasets: [{ label: 'Tickets booked', data: j.data, backgroundColor:'rgba(102,126,234,0.3)', borderColor:'#667eea', fill:true }]},
      options: { responsive:true, maintainAspectRatio:false }
    });
  });

// Fetch revenue by provider
fetch('/bus_booking/api/reports_revenue_by_provider.php')
  .then(r=>r.json())
  .then(j=>{
    new Chart(document.getElementById('chartRevenue'), {
      type: 'doughnut',
      data: { labels: j.labels, datasets: [{ label:'Revenue', data:j.data, backgroundColor:['#667eea','#764ba2','#ff6b6b','#ffa41b'] }]},
      options: { responsive:true, maintainAspectRatio:false }
    });
  });

// Fetch most popular schedules
fetch('/bus_booking/api/reports_popular_schedule.php')
  .then(r=>r.json())
  .then(j=>{
    new Chart(document.getElementById('chartPopular'), {
      type: 'horizontalBar',
      data: { labels:j.labels, datasets:[{ label:'Tickets', data:j.data, backgroundColor:'#764ba2' }]},
      options: { responsive:true, maintainAspectRatio:false }
    });
  });

// Fetch total summary
fetch('/bus_booking/api/reports_summary.php')
  .then(r=>r.json())
  .then(j=>{
    document.getElementById('totalBookings').textContent = j.totalBookings;
    document.getElementById('totalRevenue').textContent = j.totalRevenue;
    document.getElementById('popularRoute').textContent = j.popularRoute;
  });

  // Promo strip navigation (hide scrollbar, arrows scroll by one card)
  document.addEventListener('DOMContentLoaded', ()=>{
    const track = document.querySelector('.promo-track');
      if (!track) return;

    const GAP = 18;
      console.log('Promo script: track=', !!track);
    function scrollByCard(amount){
      track.scrollBy({ left: amount, behavior: 'smooth' });
    }

    function cardStep(){
      const card = track.querySelector('.promo-card');
      if (!card) return Math.round(track.clientWidth * 0.8);
      return card.offsetWidth + GAP;
    }

    // show/hide arrows removed; instead we keep snapping and native scrollbar
    function updateLayout(){
      // no-op for now, but kept for future adjustments
    }
    track.addEventListener('scroll', updateLayout);
    window.addEventListener('resize', updateLayout);
    updateLayout();

    // keyboard support
    track.tabIndex = 0;
    track.addEventListener('keydown', (e)=>{
      if (e.key === 'ArrowRight') scrollByCard(cardStep());
      if (e.key === 'ArrowLeft') scrollByCard(-cardStep());
    });
    // allow mouse wheel (vertical) to scroll the track horizontally
    function wheelToScroll(e){
      if (Math.abs(e.deltaY) > Math.abs(e.deltaX)){
        e.preventDefault();
        const multiplier = 1.4;
        track.scrollBy({ left: e.deltaY * multiplier });
      }
    }
    track.addEventListener('wheel', wheelToScroll, { passive: false });
    // also handle wheel on the surrounding strip (covers area around track)
    const strip = document.querySelector('.promo-strip');
    if (strip && strip !== track) strip.addEventListener('wheel', wheelToScroll, { passive: false });

    let isDown = false, startX, scrollStart;
    track.addEventListener('mousedown', (e)=>{
      isDown = true;
      track.classList.add('is-dragging');
      startX = e.pageX - track.offsetLeft;
      scrollStart = track.scrollLeft;
      e.preventDefault();
    });
    window.addEventListener('mousemove', (e)=>{
      if(!isDown) return;
      const x = e.pageX - track.offsetLeft;
      const walk = (x - startX) * 1; // scroll-fast multiplier
      track.scrollLeft = scrollStart - walk;
    });
    window.addEventListener('mouseup', ()=>{
      if (!isDown) return;
      isDown = false;
      track.classList.remove('is-dragging');
    });

    // Ensure nav visibility is correct after images/layout settle
    setTimeout(updateNav, 250);
  });
