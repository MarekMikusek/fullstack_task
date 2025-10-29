document.addEventListener("DOMContentLoaded", () => {
  const adId = window.AD_ID;
  if (!adId) return;

  fetch(`/ads/${adId}/track-impression`, { method: "POST" });

  const img = document.getElementById("adImage");
  if (img) {
    img.addEventListener("click", () => {
      fetch(`/ads/${adId}/track-click`, { method: "POST" });
      alert("Ad clicked!");
    });
  }
});
